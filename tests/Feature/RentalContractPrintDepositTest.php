<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Building;
use App\Models\Contract;
use App\Models\Floor;
use App\Models\PaymentList;
use App\Models\Permission;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\RentalcontractModel;
use App\Models\RentBill;
use App\Models\Renter;
use App\Models\Room;
use App\Models\User;
use App\Models\UserHasBranch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * พิมพ์สัญญาเช่า (GET room/print-rental-contract/{id})
 *
 * token {เงินประกันห้อง} / {เงินประกันห้อง(ตัวอักษร)} ต้องใช้เฉพาะยอด "เงินประกันห้อง"
 * ไม่รวมค่าคีย์การ์ด/รายการอื่นในบิลค่าประกัน (contracts.security_deposit เก็บยอดรวมทุกรายการ)
 *
 * ข้อมูลทดสอบสร้างใน transaction แล้ว rollback ทั้งหมด ไม่ทิ้งอะไรไว้ในฐานข้อมูล
 */
class RentalContractPrintDepositTest extends TestCase
{
    use DatabaseTransactions;

    private const TEMPLATE = '<p>DEPOSIT=[{เงินประกันห้อง}] TEXT=[{เงินประกันห้อง(ตัวอักษร)}]</p>'
        .'<p>RENT=[{ค่าเช่าห้อง}] FURNITURE=[{ค่าเช่าเฟอร์นิเจอร์}] RENT_ONLY=[{ค่าเช่าห้องไม่รวมค่าเฟอร์นิเจอร์}]</p>';

    private Branch $branch;
    private Room $room;
    private Contract $contract;

    protected function setUp(): void
    {
        parent::setUp();

        $branch = new Branch;
        $branch->name = 'สาขาทดสอบพิมพ์สัญญา';
        $branch->ref_apartment_id = 1;
        $branch->save();
        $this->branch = $branch;

        $building = new Building;
        $building->name = 'ตึกทดสอบ';
        $building->ref_branch_id = $branch->id;
        $building->save();

        $floor = new Floor;
        $floor->name = '1';
        $floor->ref_building_id = $building->id;
        $floor->save();

        $room = new Room;
        $room->name = 'E2E-001';
        $room->occupancy_id = random_int(900000000, 999999999);
        $room->status = 2;
        $room->rent = 3500;
        $room->minimum_water_bill = 0;
        $room->ref_floor_id = $floor->id;
        $room->save();
        $this->room = $room;

        $renter = new Renter;
        $renter->ref_branch_id = $branch->id;
        $renter->prefix = 'นาย';
        $renter->name = 'ทดสอบ';
        $renter->surname = 'พิมพ์สัญญา';
        $renter->phone = '0800000000';
        $renter->id_card_number = '1234567890123';
        $renter->booking_date = '2026-01-01';
        $renter->booking_channel = 'walk-in';
        $renter->save();

        // security_deposit = ยอดรวมทุกรายการในบิลค่าประกัน (เงินประกันห้อง 4,000 + ค่าคีย์การ์ด 200)
        $contract = new Contract;
        $contract->occupancy_id = $room->occupancy_id;
        $contract->ref_renter_id = $renter->id;
        $contract->ref_room_id = $room->id;
        $contract->phone = '0800000000';
        $contract->id_card_number = '1234567890123';
        $contract->contract_date = '2026-01-01';
        $contract->period = 6;
        $contract->security_deposit = 4200;
        $contract->save();
        $this->contract = $contract;

        $setting = new RentalcontractModel;
        $setting->ref_branch_id = $branch->id;
        $setting->detail = self::TEMPLATE;
        $setting->save();
    }

    private function makeUser(): User
    {
        $user = new User;
        $user->name = 'ทดสอบพิมพ์สัญญา';
        $user->username = uniqid('rcp_');
        $user->salary = '10000';
        $user->ref_position_id = 1;
        $user->email = uniqid('rcp_').'@example.test';
        $user->phone = '0800000000';
        $user->work_start_date = '2024-01-01';
        $user->ref_user_id = 0;
        $user->password = Hash::make('secret');
        $user->save();

        $uhb = new UserHasBranch;
        $uhb->ref_user_id = $user->id;
        $uhb->ref_branch_id = $this->branch->id;
        $uhb->ref_position_id = 1;
        $uhb->save();

        foreach (Permission::get() as $permission) {
            $row = new PermissionGroupHasUserBranch;
            $row->ref_user_id = $user->id;
            $row->ref_branch_id = $this->branch->id;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->ref_permission_id = $permission->id;
            $row->status = 1;
            $row->save();
        }

        return $user;
    }

    /** บิลค่าประกันของสัญญา พร้อมรายการ [title => price] */
    private function makeDepositBill(array $items): RentBill
    {
        $bill = new RentBill;
        $bill->invoice_number = uniqid('INVE2E');
        $bill->ref_room_id = $this->room->id;
        $bill->ref_contract_id = $this->contract->id;
        $bill->ref_room_for_rent_id = 0;
        $bill->month = 1;
        $bill->year = 2026;
        $bill->ref_status_id = 7; // ค้างชำระ
        $bill->ref_type_id = 2;   // ค่าประกันห้อง
        $bill->ref_user_id = 0;
        $bill->save();

        foreach ($items as $title => $price) {
            $row = new PaymentList;
            $row->title = $title;
            $row->price = $price;
            $row->ref_payment_id = $bill->id;
            $row->document_type = 1;
            $row->discount = 0;
            $row->save();
        }

        return $bill;
    }

    private function printContract(): string
    {
        $response = $this->actingAs($this->makeUser())
            ->withSession(['branch_id' => $this->branch->id])
            ->get('/room/print-rental-contract/'.$this->room->id);

        $response->assertStatus(200);

        return $response->getContent();
    }

    /** มีค่าคีย์การ์ดในบิลค่าประกัน -> สัญญาต้องแสดงเฉพาะเงินประกันห้อง 4,000 ไม่ใช่ 4,200 */
    public function test_print_uses_room_deposit_only_excluding_keycard(): void
    {
        $this->makeDepositBill([PaymentList::DEPOSIT_TITLE => 4000, 'ค่าคีย์การ์ด' => 200]);

        $html = $this->printContract();

        $this->assertStringContainsString('DEPOSIT=[4,000 บาท]', $html);
        $this->assertStringContainsString('TEXT=[สี่พันบาทถ้วน]', $html);
        $this->assertStringNotContainsString('4,200', $html);
        $this->assertStringNotContainsString('สองร้อย', $html);
    }

    /** รายการอื่นที่ไม่ใช่ "เงินประกันห้อง" (ชื่ออะไรก็ตาม) ก็ไม่นับเป็นเงินประกัน */
    public function test_print_excludes_any_other_extra_item(): void
    {
        $this->makeDepositBill([PaymentList::DEPOSIT_TITLE => 4000, 'ค่าคีย์การ์ด' => 200, 'ค่ารีโมทแอร์' => 300]);

        $html = $this->printContract();

        $this->assertStringContainsString('DEPOSIT=[4,000 บาท]', $html);
        $this->assertStringContainsString('TEXT=[สี่พันบาทถ้วน]', $html);
    }

    /** หักค่าจอง (ส่วนลด) ไม่ทำให้ยอดเงินประกันในสัญญาลดลง */
    public function test_print_is_not_reduced_by_booking_deduction(): void
    {
        $bill = $this->makeDepositBill([PaymentList::DEPOSIT_TITLE => 4000, 'ค่าคีย์การ์ด' => 200]);

        $row = new PaymentList;
        $row->title = 'หักจากค่าจองห้องพัก';
        $row->price = 1000;
        $row->ref_payment_id = $bill->id;
        $row->document_type = 1;
        $row->discount = 1;
        $row->save();

        $html = $this->printContract();

        $this->assertStringContainsString('DEPOSIT=[4,000 บาท]', $html);
        $this->assertStringContainsString('TEXT=[สี่พันบาทถ้วน]', $html);
    }

    /** ยังไม่มีบิลค่าประกัน -> ใช้ยอด security_deposit ของสัญญาตามเดิม */
    public function test_print_falls_back_to_contract_deposit_when_no_deposit_bill(): void
    {
        $html = $this->printContract();

        $this->assertStringContainsString('DEPOSIT=[4,200 บาท]', $html);
        $this->assertStringContainsString('TEXT=[สี่พันสองร้อยบาทถ้วน]', $html);
    }

    /** ห้องมีค่าเช่า 3,500 + เฟอร์นิเจอร์ 500 + แอร์ 300 แล้วตั้งว่าสัญญาเลือกเอารายการไหน */
    private function setRentChoice(?int $useFurniture, ?int $useAir): void
    {
        $this->room->furniture_rental = 500;
        $this->room->air_rental = 300;
        $this->room->save();

        $this->contract->use_furniture_rental = $useFurniture;
        $this->contract->use_air_rental = $useAir;
        $this->contract->save();
    }

    /** สัญญาเลือกเอาทั้งเฟอร์นิเจอร์และแอร์ -> ค่าเช่าในสัญญา = 3,500 + 500 + 300 */
    public function test_rent_includes_furniture_and_air_when_contract_takes_both(): void
    {
        $this->setRentChoice(1, 1);

        $html = $this->printContract();

        $this->assertStringContainsString('RENT=[4,300 บาท]', $html);
        $this->assertStringContainsString('FURNITURE=[500 บาท]', $html);
        $this->assertStringContainsString('RENT_ONLY=[3,500 บาท]', $html);
    }

    /** สัญญาเลือกเอาเฟอร์นิเจอร์ ไม่เอาแอร์ -> ค่าเช่าในสัญญา = 3,500 + 500 */
    public function test_rent_excludes_air_when_contract_does_not_take_it(): void
    {
        $this->setRentChoice(1, 0);

        $html = $this->printContract();

        $this->assertStringContainsString('RENT=[4,000 บาท]', $html);
        $this->assertStringContainsString('FURNITURE=[500 บาท]', $html);
    }

    /** สัญญาเลือกเอาแอร์ ไม่เอาเฟอร์นิเจอร์ -> ค่าเช่าในสัญญา = 3,500 + 300 และค่าเฟอร์นิเจอร์ = 0 */
    public function test_rent_excludes_furniture_when_contract_does_not_take_it(): void
    {
        $this->setRentChoice(0, 1);

        $html = $this->printContract();

        $this->assertStringContainsString('RENT=[3,800 บาท]', $html);
        $this->assertStringContainsString('FURNITURE=[0 บาท]', $html);
    }

    /** สัญญาไม่เอาทั้งคู่ -> ค่าเช่าในสัญญา = ค่าเช่าห้องอย่างเดียว */
    public function test_rent_is_room_rent_only_when_contract_takes_neither(): void
    {
        $this->setRentChoice(0, 0);

        $html = $this->printContract();

        $this->assertStringContainsString('RENT=[3,500 บาท]', $html);
        $this->assertStringContainsString('FURNITURE=[0 บาท]', $html);
        $this->assertStringContainsString('RENT_ONLY=[3,500 บาท]', $html);
    }
}
