<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\Meter;
use App\Models\PaymentList;
use App\Models\RentBill;
use App\Models\Room;
use App\Models\RoomForRents;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyRentBills extends Command
{
    protected $signature = 'bills:generate-monthly-rent {--branch_id= : สร้างเฉพาะ branch นี้ (ใช้ตอน trigger จาก SettingController)}';

    protected $description = 'สร้างบิลค่าเช่ารายเดือนอัตโนมัติ — รันเฉพาะ branch ที่วันนี้ถึง billing_date แล้ว (idempotent: ห้องที่มีบิลเดือนนี้แล้วจะข้าม)';

    public function handle()
    {
        $today = (int) date('d');
        $month = date('m');
        $year  = date('Y');

        $branchQuery = Branch::query()->whereNotNull('billing_date');
        if ($branchId = $this->option('branch_id')) {
            $branchQuery->where('id', $branchId);
        }

        foreach ($branchQuery->get() as $branch) {
            if ((int) $branch->billing_date > $today) {
                continue; // ยังไม่ถึงวัน billing_date
            }
            $this->generateForBranch($branch, $month, $year);
        }

        return Command::SUCCESS;
    }

    private function generateForBranch($branch, $month, $year)
    {
        // หาห้องที่ "มีผู้เช่าอยู่" และ "ยังไม่มีบิลค่าเช่าเดือนนี้"
        $rooms = Room::whereDoesntHave('rent_bill', function ($q) use ($month, $year) {
                            $q->where('ref_type_id', 1)
                              ->where('rent_bills.year', $year)
                              ->where('rent_bills.month', $month);
                        })
                        ->whereHas('floor.building', function ($q) use ($branch) {
                            $q->where('ref_branch_id', $branch->id);
                        })
                        ->where('status', 2)
                        ->get();

        if ($rooms->isEmpty()) {
            return;
        }

        // เลข invoice running ตามรูปแบบเดิม (จาก BillController::index)
        // scope ด้วย prefix ของเลข invoice ตรงๆ กันเลขซ้ำ (เดิม query ด้วย month แต่บิลบันทึกคนละ month กับ prefix)
        $seqYear  = (int) date('Y');
        $seqMonth = (int) date('m') - 1;
        $invoicePrefix = 'INV' . $seqYear . str_pad($seqMonth, 2, '0', STR_PAD_LEFT);
        $sequence = RentBill::maxInvoiceSequence($invoicePrefix);

        // วันทำบิลของเดือนนี้ (เดือนที่มีวันน้อยกว่า billing_date → วันสุดท้ายของเดือน)
        $billingDateThisMonth = date('Y-m-d', mktime(0, 0, 0, (int) $month, min((int) $branch->billing_date, (int) date('t')), (int) $year));

        $created = 0;
        foreach ($rooms as $room) {
            // เข้าพักหลังวันทำบิลของเดือนนี้ → บิลค่าเช่าเดือนแรกเป็นเดือนถัดไป (เหมือน RoomController::insert_contract)
            if ($room->contract && $room->contract->contract_date > $billingDateThisMonth) {
                continue;
            }
            try {
                $sequence++;
                $invoiceCode = 'INV' . $seqYear . str_pad($seqMonth, 2, '0', STR_PAD_LEFT) . str_pad($sequence, 6, '0', STR_PAD_LEFT);
                $this->createBillForRoom($room, $month, $year, $invoiceCode);
                $created++;
            } catch (\Throwable $e) {
                Log::error("[bills:generate-monthly-rent] room {$room->id} (branch {$branch->id}) failed: " . $e->getMessage());
            }
        }

        Log::info("[bills:generate-monthly-rent] branch {$branch->id}: created {$created}/{$rooms->count()} bills for {$month}/{$year}");
    }

    private function createBillForRoom($room, $month, $year, $invoiceCode)
    {
        DB::beginTransaction();
        try {
            $meter = Meter::where('ref_room_id', $room->id)
                          ->where('month', $month)
                          ->where('year', $year)
                          ->first();

            // บิลค่าเช่าล่าสุดก่อนเดือนนี้ (ห้ามใช้ $room->rent_bill_rent — hasOne ไม่เรียงลำดับ ได้บิลใบแรกสุดของห้อง)
            $prevBill = RentBill::where('ref_room_id', $room->id)
                                ->where('ref_type_id', 1)
                                ->whereRaw('(year * 100 + month) < ?', [(int) $year * 100 + (int) $month])
                                ->orderByDesc('year')->orderByDesc('month')->orderByDesc('id')
                                ->first();

            // บิลค่าเช่าเดือนแรกของสัญญา → เลขมิเตอร์แรกเข้าในสัญญา
            // เดือนอื่น: เลขตั้งต้นงวด = เลขในบิลค่าเช่าเดือนก่อน
            // ไม่มีบิลเดือนก่อน (ห้องเข้าใหม่/ไม่ได้นำเข้าบิล) → ใช้เลขมิเตอร์เดือนก่อนจากเมนูมิเตอร์
            // ถ้าเมนูมิเตอร์ก็ไม่มี → ใช้เลขมิเตอร์เข้าพักในสัญญา (เหมือน RoomController::create_rent_bill)
            $contract = $room->contract;
            if ($contract && $contract->water_meter_start_living !== null && $contract->electricity_meter_start_living !== null
                && RentBill::isFirstRentBillOfContract($contract, $year, $month)) {
                // บิลค่าเช่าเดือนแรกของผู้เช่า → เลขมิเตอร์แรกเข้าในสัญญาเสมอ (ห้ามใช้เลขในบิลของผู้เช่าคนเก่า)
                $waterStart = (int) $contract->water_meter_start_living;
                $eleStart   = (int) $contract->electricity_meter_start_living;
                $roomForRentId = RoomForRents::where('ref_room_id', $room->id)->where('is_advance_booking', 0)->latest('id')->value('id');
            } elseif ($prevBill) {
                $waterStart = (int) $prevBill->water_unit;
                $eleStart   = (int) $prevBill->electricity_unit;
                $roomForRentId = $prevBill->ref_room_for_rent_id;
            } else {
                $prev = date_create("{$year}-{$month}-01")->modify('-1 month');
                $meterPrevious = Meter::where('ref_room_id', $room->id)
                                      ->where('month', $prev->format('m'))
                                      ->where('year', $prev->format('Y'))
                                      ->first();
                $waterStart = $meterPrevious ? (int) $meterPrevious->water_unit       : (int) ($room->contract->water_meter_start_living ?? 0);
                $eleStart   = $meterPrevious ? (int) $meterPrevious->electricity_unit : (int) ($room->contract->electricity_meter_start_living ?? 0);
                $roomForRentId = RoomForRents::where('ref_room_id', $room->id)->where('is_advance_booking', 0)->latest('id')->value('id');
            }

            // เลขปัจจุบัน = มิเตอร์เดือนนี้จากเมนูมิเตอร์; ไม่มี → เท่ากับเลขตั้งต้น (หน่วยใช้ 0)
            $waterCurrent = $meter ? (int) $meter->water_unit       : $waterStart;
            $eleCurrent   = $meter ? $meter->electricity_unit       : $eleStart;

            // max(0, ...) กันหน่วยใช้ติดลบ: ห้องที่ดึงเลขจากเครื่องไม่ได้ ถูกสร้างมิเตอร์เป็น 0 (SyncElectricityMeters)
            $current_month_usage_water       = max(0, $waterCurrent - $waterStart);
            $current_month_usage_electricity = max(0, $eleCurrent - $eleStart);

            // ยอดค่าน้ำ/ค่าไฟ + ขั้นต่ำเป็นจำนวนเงิน (ค่าน้ำ how_to_cal_water 4, ค่าไฟ how_to_cal_ele 3) แบบเดียวกับ IncompleteBillSync
            $waterAmount = $room->water_baht_per_unit * (int) $current_month_usage_water;
            if ($room->how_to_cal_water == 4 && $waterAmount < $room->minimum_water_bill) {
                $waterAmount = $room->minimum_water_bill;
            }
            $eleAmount = $room->ele_baht_per_unit * (int) $current_month_usage_electricity;
            if ($room->how_to_cal_ele == 3 && $eleAmount < $room->minimum_ele_bill) {
                $eleAmount = $room->minimum_ele_bill;
            }

            $r_b_room = new RentBill;
            $r_b_room->ref_room_for_rent_id = $roomForRentId;
            $r_b_room->month                = $month;
            $r_b_room->year                 = $year;
            // view/IncompleteBillSync ใช้ค่านี้แสดง "(ปัจจุบัน - ตั้งต้น = หน่วย)" และคิดยอดใหม่
            $r_b_room->previous_water_unit       = $waterStart;
            $r_b_room->previous_electricity_unit = $eleStart;
            $r_b_room->electricity_unit     = $eleCurrent;
            $r_b_room->electricity_amount   = $eleAmount;
            $r_b_room->water_unit           = $waterCurrent;
            $r_b_room->water_amount         = $waterAmount;
            $r_b_room->invoice_number       = $invoiceCode;
            $r_b_room->ref_room_id          = $room->id;
            $r_b_room->ref_contract_id      = $room->contract->id ?? null;
            $r_b_room->ref_status_id        = 3; // ค้างชำระ
            $r_b_room->ref_type_id          = 1; // ค่าเช่าห้อง
            $r_b_room->ref_user_id          = Auth::id() ?? 1; // fallback = 1 เมื่อรันจาก scheduler
            $r_b_room->save();

            // ค่าเช่าห้อง + ค่าเช่าเฟอร์นิเจอร์ + ค่าเช่าแอร์ แยกบรรทัดตามเมนูตั้งค่าค่าเช่าห้อง
            \App\Services\RoomRentLines::create($r_b_room->id, $room, "ค่าเช่าห้อง (Room rate) {$room->name} เดือน {$month}/{$year}");

            $pay = new PaymentList;
            $pay->title          = "ค่าน้ำ (Water rate) เดือน {$month} (";
            $pay->unit           = (int) $waterCurrent;
            $pay->price          = $waterAmount;
            $pay->ref_payment_id = $r_b_room->id;
            $pay->document_type  = 1;
            $pay->save();

            $pay = new PaymentList;
            $pay->title          = "ค่าไฟฟ้า (Electrical rate) เดือน {$month} (" . (int) $eleCurrent . " - " . (int) $eleStart . " = " . (int) $current_month_usage_electricity . " ยูนิต)";
            $pay->unit           = (int) $eleCurrent;
            $pay->price          = $eleAmount;
            $pay->ref_payment_id = $r_b_room->id;
            $pay->document_type  = 1;
            $pay->save();

            // ค่าบริการ/ส่วนลดของห้อง จากเมนูค่าบริการ-ส่วนลด (ผูก ref_service_id / ref_discount_id ไว้ให้ sync ตามเมนูได้ภายหลัง)
            \App\Services\IncompleteBillSync::syncBillServicesDiscounts($r_b_room);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
