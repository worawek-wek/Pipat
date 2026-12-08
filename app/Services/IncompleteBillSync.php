<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Meter;
use App\Models\PaymentList;
use App\Models\RentBill;
use App\Models\Room;
use App\Models\RoomHasDiscount;
use App\Models\RoomHasService;

class IncompleteBillSync
{
    /**
     * อัปเดตบิลค่าเช่า "ไม่สมบูรณ์" (ref_type_id=1, ref_status_id=3) ของห้อง/เดือนนั้น
     * ให้ตรงกับเลขมิเตอร์ + ยอดค่าน้ำ/ค่าไฟ ปัจจุบัน
     *
     * เรียกหลังอัปเดตมิเตอร์: ไฟจาก schedule (SyncElectricityMeters), น้ำจากผู้ใช้ (water_unit_update)
     * - baseline ต้นงวด (previous_*_unit) บนบิลคงเดิม ไม่แตะ
     * - ไม่ยุ่งกับบิลที่คอนเฟิร์มแล้ว (status != 3)
     */
    public static function sync($roomId, $month, $year): bool
    {
        $month = str_pad((int) $month, 2, '0', STR_PAD_LEFT);
        $year  = (int) $year;

        // บิลที่เคยคอนเฟิร์มแล้วถูกยกเลิกใบแจ้งหนี้ (confirm_locked) → อัปเดตเฉพาะค่าน้ำ ค่าไฟคงตามที่คอนเฟิร์มไว้
        $bill = RentBill::where('ref_type_id', 1)
                        ->where('ref_status_id', 3) // เฉพาะบิลไม่สมบูรณ์
                        ->where('ref_room_id', $roomId)
                        ->where('month', $month)
                        ->where('year', $year)
                        ->first();

        $room = Room::find($roomId);

        if (!$bill || !$room) {
            return false;
        }

        $eleLocked = (bool) $bill->confirm_locked;

        if (self::meterLocked($bill, $room)) {
            // เลยวันทำบิลแล้ว → ไม่ดึงเลขจากเมนูมิเตอร์ ใช้เลขเดิมในบิล (ยังคิดยอดใหม่ได้ เช่นตอนแก้เลขตั้งต้นในสัญญา)
            $waterCurrent = (int) $bill->water_unit;
            $eleCurrent   = (int) $bill->electricity_unit;
        } else {
            $meter = Meter::where('ref_room_id', $roomId)->where('month', $month)->where('year', $year)->first();
            if (!$meter) {
                return false;
            }
            $waterCurrent = (int) $meter->water_unit;
            $eleCurrent   = (int) $meter->electricity_unit;
        }

        $waterStart = (int) $bill->previous_water_unit;
        $eleStart   = (int) $bill->previous_electricity_unit;

        $usageWater = max(0, $waterCurrent - $waterStart);
        $usageEle   = max(0, $eleCurrent - $eleStart);

        $waterAmount = $room->water_baht_per_unit * $usageWater;
        if ($room->how_to_cal_water == 4 && $waterAmount < $room->minimum_water_bill) {
            $waterAmount = $room->minimum_water_bill;
        }

        $eleAmount = $room->ele_baht_per_unit * $usageEle;
        if ($room->how_to_cal_ele == 3 && $eleAmount < $room->minimum_ele_bill) { // ค่าไฟ: 3 = ขั้นต่ำเป็นจำนวนเงิน (ค่าน้ำใช้ 4)
            $eleAmount = $room->minimum_ele_bill;
        }

        // อัปเดตหัวบิล (ค่าไฟล็อก → ไม่แตะเลข/ยอดค่าไฟ)
        $bill->water_unit         = $waterCurrent;
        $bill->water_amount       = $waterAmount;
        if (!$eleLocked) {
            $bill->electricity_unit   = $eleCurrent;
            $bill->electricity_amount = $eleAmount;
        }
        $bill->save();

        // PaymentList ค่าน้ำ: title เป็นแค่ prefix เปิดวงเล็บ (view ต่อตัวเลข+ช่องแก้ไขเอง)
        $waterList = $bill->payment_water;
        if ($waterList) {
            $waterList->title = "ค่าน้ำ (Water rate) เดือน $month (";
            $waterList->unit  = $waterCurrent;
            $waterList->price = $waterAmount;
            $waterList->save();
        }

        // PaymentList ค่าไฟ: title มีตัวเลขเต็ม (view แสดง title ตรงๆ)
        $eleList = $eleLocked ? null : $bill->payment_electricity;
        if ($eleList) {
            $eleList->title = "ค่าไฟฟ้า (Electrical rate) เดือน $month ($eleCurrent - $eleStart = $usageEle ยูนิต)";
            $eleList->unit  = $eleCurrent;
            $eleList->price = $eleAmount;
            $eleList->save();
        }

        return true;
    }

    /**
     * sync เลขมิเตอร์น้ำ/ไฟ ของบิล 1 ใบจากเมนูมิเตอร์ — ใช้ตอนโหลดหน้าบิล (BillController::datatable / invoice)
     * sync เมื่อ 1. บิลไม่สมบูรณ์ 2. เลขมิเตอร์ในบิลไม่ตรงกับเมนูมิเตอร์
     * ไม่ sync แต่คืนข้อความเตือน เมื่อ: ไม่มีแถวมิเตอร์เดือนนั้น / เลขมิเตอร์เป็น 0
     * ห้องยังไม่ตั้งราคาต่อหน่วยค่าน้ำ-ไฟ → ยัง sync (ยอดเป็น 0) และแจ้งเตือนแยก
     * คืนรายการข้อความเตือน เรื่องละ 1 แถว (น้ำ/ไฟ แยกแถว) — [] ถ้าไม่มีอะไรต้องเตือน
     */
    public static function syncMeterIfChanged($bill, $room): array
    {
        if (!$bill || !$room || $bill->ref_status_id != 3) {
            return [];
        }

        // บิลที่เคยคอนเฟิร์มแล้ว (confirm_locked) → ดูเฉพาะมิเตอร์น้ำ ค่าไฟคงตามที่คอนเฟิร์มไว้
        $eleLocked = (bool) $bill->confirm_locked;

        // เลยวันทำบิลแล้ว → เลขมิเตอร์ในบิลล็อค ไม่ sync จากเมนูมิเตอร์อีก
        if (self::meterLocked($bill, $room)) {
            return [];
        }

        $period = $bill->month . '/' . $bill->year;
        $meter  = Meter::where('ref_room_id', $bill->ref_room_id)->where('month', $bill->month)->where('year', $bill->year)->first();

        if (!$meter) {
            return array_values(array_filter([
                "ไม่พบเลขมิเตอร์น้ำ เดือน $period ในเมนูมิเตอร์ — เลขน้ำในบิลยังไม่ได้อัพเดท",
                $eleLocked ? null : "ไม่พบเลขมิเตอร์ไฟ เดือน $period ในเมนูมิเตอร์ — เลขไฟในบิลยังไม่ได้อัพเดท",
            ]));
        }

        $warnings = [];
        if ((int) $meter->water_unit == 0) {
            $warnings[] = "เลขมิเตอร์น้ำ เดือน $period ในเมนูมิเตอร์เป็น 0 — เลขน้ำในบิลยังไม่ได้อัพเดท";
        }
        if (!$eleLocked && (int) $meter->electricity_unit == 0) {
            $warnings[] = "เลขมิเตอร์ไฟ เดือน $period ในเมนูมิเตอร์เป็น 0 — เลขไฟในบิลยังไม่ได้อัพเดท";
        }
        if ($warnings) {
            return $warnings;
        }

        // ห้องยังไม่ตั้งราคาต่อหน่วย → ยังอัพเดทเลขตามปกติ (ยอดคิดเป็น 0) แค่แจ้งเตือนแยกไว้
        if ($room->water_baht_per_unit === null) {
            $warnings[] = "ห้องยังไม่ได้ตั้งราคาต่อหน่วยค่าน้ำ";
        }
        if (!$eleLocked && $room->ele_baht_per_unit === null) {
            $warnings[] = "ห้องยังไม่ได้ตั้งราคาต่อหน่วยค่าไฟ";
        }

        // บิลแรกเข้า → เลขตั้งต้นต้องเท่ากับเลขมิเตอร์เข้าพักในสัญญา
        // เดือนอื่น: บิลเดือนก่อนคอนเฟิร์มแล้ว (status != 3) → เลขตั้งต้นต้องเท่ากับเลขในบิลเดือนก่อน
        // กันกรณีบิลเดือนนี้ถูกสร้างตอนบิลเดือนก่อนยังไม่มีเลขมิเตอร์ แล้วเลขตั้งต้นค้างเป็นค่าเก่า
        $baselineChanged = self::syncBaselineFromPrevBill($bill, $eleLocked);

        $waterSame = (int) $bill->water_unit == (int) $meter->water_unit;
        $eleSame   = $eleLocked || (int) $bill->electricity_unit == (int) $meter->electricity_unit;
        if (!$baselineChanged && $waterSame && $eleSame) {
            return $warnings;
        }

        self::sync($bill->ref_room_id, $bill->month, $bill->year);

        // sync() ไม่ได้คิดยอดรวมหัวบิล → คิดใหม่จากรายการทั้งหมด (แบบเดียวกับ syncRent)
        $bill->refresh();
        $bill->load('payment_list');
        $bill->total = $bill->total_amount;
        $bill->save();

        return $warnings;
    }

    /**
     * ล็อคเลขมิเตอร์ในบิลหรือยัง: วันนี้เลย "วันทำบิล" (branches.billing_date) ของเดือนบิลไปแล้ว
     * วันทำบิล = วันสุดท้ายที่ยังอัปเดตเลขมิเตอร์เข้าบิลได้ → เริ่มล็อควันถัดไป (เช่น ตั้ง 24 → ล็อคตั้งแต่ 25)
     * เดือนที่มีวันน้อยกว่า billing_date (เช่น ตั้ง 31 แต่ ก.พ.) → อัปเดตได้ถึงวันสุดท้ายของเดือน
     * สาขาไม่ได้ตั้ง billing_date → ไม่ล็อค
     */
    public static function meterLocked($bill, $room): bool
    {
        $branchId = $room->floor?->building?->ref_branch_id;
        $billingDate = $branchId ? (int) Branch::where('id', $branchId)->value('billing_date') : 0;
        if ($billingDate < 1) {
            return false;
        }

        $daysInMonth = (int) date('t', strtotime(sprintf('%04d-%02d-01', $bill->year, $bill->month)));
        $lockDate = sprintf('%04d-%02d-%02d', $bill->year, $bill->month, min($billingDate, $daysInMonth));

        return date('Y-m-d') > $lockDate;
    }

    /**
     * ตั้งเลขตั้งต้น (previous_*_unit) ของบิลไม่สมบูรณ์
     * - บิลค่าเช่าเดือนแรกของสัญญา → เลขมิเตอร์เข้าพักในสัญญา (กันกรณีแก้เลขในสัญญาภายหลังแล้วบิลไม่ตาม)
     *   (ไม่ผูกกับเดือนที่ทำสัญญา: เข้าพักหลังวันทำบิล บิลแรกจะเป็นเดือนถัดไป)
     * - เดือนอื่น → เลขน้ำ/ไฟ ในบิลค่าเช่าเดือนก่อน ที่คอนเฟิร์มแล้ว (ของสัญญาเดียวกันเท่านั้น)
     * $keepEle = true (บิลเคยคอนเฟิร์ม ค่าไฟล็อก) → ปรับเฉพาะเลขตั้งต้นน้ำ
     * คืน true ถ้ามีการเปลี่ยนเลข (ผู้เรียกต้อง sync ยอดใหม่)
     */
    private static function syncBaselineFromPrevBill($bill, bool $keepEle = false): bool
    {
        $contract = $bill->contract;
        $isFirstBill = RentBill::isFirstRentBillOfContract($contract, $bill->year, $bill->month);

        if ($isFirstBill) {
            if ($contract->electricity_meter_start_living === null || $contract->water_meter_start_living === null) {
                return false;
            }
            $waterStart = (int) $contract->water_meter_start_living;
            $eleStart   = (int) $contract->electricity_meter_start_living;
        } else {
            $prev = date_create(sprintf('%04d-%02d-01', $bill->year, $bill->month))->modify('-1 month');
            $prevBill = RentBill::where('ref_type_id', 1)
                                ->where('ref_room_id', $bill->ref_room_id)
                                ->where('month', (int) $prev->format('m'))
                                ->where('year', (int) $prev->format('Y'))
                                ->where('ref_status_id', '!=', 3)
                                ->first();

            // บิลเดือนก่อนเป็นของสัญญาอื่น (ผู้เช่าคนเก่า) → ห้ามใช้เลขของคนเก่า
            if (!$prevBill || $prevBill->ref_contract_id != $bill->ref_contract_id) {
                return false;
            }

            $waterStart = (int) $prevBill->water_unit;
            $eleStart   = (int) $prevBill->electricity_unit;
        }

        if ($keepEle) {
            $eleStart = (int) $bill->previous_electricity_unit;
        }

        if ((int) $bill->previous_water_unit == $waterStart && (int) $bill->previous_electricity_unit == $eleStart) {
            return false;
        }

        $bill->previous_water_unit       = $waterStart;
        $bill->previous_electricity_unit = $eleStart;
        $bill->save();
        return true;
    }

    /**
     * อัปเดตรายการ "ค่าเช่าห้อง (Room rate)" ในบิลค่าเช่า "ไม่สมบูรณ์" ทุกใบของห้องนี้
     * ให้ตรงกับค่าเช่าปัจจุบันของห้อง (rent + furniture_rental/air_rental เฉพาะที่สัญญาเลือกเอา)
     *
     * เรียกหลังแก้ค่าเช่าห้อง (SettingController::room_rent_update) เท่านั้น
     * - ไม่ผูกกับ sync() เพราะบิลที่ import จาก Excel ก็เป็นสถานะ 3 และใช้ค่าเช่าตามไฟล์ → จะโดนเขียนทับทุกรอบ sync
     * - ไม่ยุ่งกับบิลที่คอนเฟิร์มแล้ว (status != 3)
     * คืนจำนวนบิลที่อัปเดต
     */
    public static function syncRent($roomId): int
    {
        $room = Room::find($roomId);
        if (!$room) {
            return 0;
        }

        $bills = RentBill::where('ref_type_id', 1)
                         ->where('ref_status_id', 3) // เฉพาะบิลไม่สมบูรณ์ (รวมบิลที่เคยคอนเฟิร์ม: ล็อกเฉพาะค่าไฟ)
                         ->where('ref_room_id', $roomId)
                         ->get();

        $updated = 0;
        foreach ($bills as $bill) {
            if (self::syncRentBill($bill, $room)) {
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * ปรับรายการ "ค่าเช่าห้อง (Room rate)" ของบิลไม่สมบูรณ์ 1 ใบ ให้ตรงกับค่าเช่าปัจจุบันของห้อง
     * คืน true ถ้ามีการอัปเดต
     */
    public static function syncRentBill($bill, $room): bool
    {
        if (!$bill || !$room || $bill->ref_status_id != 3) {
            return false;
        }

        $rentList = $bill->payment_rent_room;
        if (!$rentList) {
            return false;
        }

        // เฟอร์นิเจอร์/แอร์ คิดตามที่สัญญาของบิลเลือกเอา (ไม่เอา = 0) — RoomRentLines::extras
        $extras = RoomRentLines::extras($room, RoomRentLines::contractOfBill($bill, $room));

        // ค่าเช่ารวมเป็นบรรทัดเดียว: "ค่าเช่าห้อง (Room rate)" = rent + เฟอร์นิเจอร์/แอร์ ที่เอา
        // บิลที่เคยสร้างแบบแยกบรรทัดเฟอร์นิเจอร์/แอร์ → ลบบรรทัดแยกทิ้ง ยอดไปรวมที่บรรทัดค่าเช่าห้อง
        $rentPrice = $room->rent + array_sum($extras);

        $changed = false;
        $extraLines = PaymentList::where('ref_payment_id', $bill->id)
                                 ->where('document_type', 1)
                                 ->where('paid', 0)
                                 ->whereIn('title', array_keys($extras))
                                 ->get();
        foreach ($extraLines as $line) {
            $line->delete();
            $changed = true;
        }

        if ($rentList->price != $rentPrice) {
            $rentList->price = $rentPrice;
            $rentList->save();
            $changed = true;
        }

        if (!$changed) {
            return false;
        }

        // ยอดรวมหัวบิล คิดใหม่จากรายการทั้งหมด (แบบเดียวกับ BillController::incomplete_update)
        $bill->load('payment_list');
        $bill->total = $bill->total_amount;
        $bill->save();

        return true;
    }

    /**
     * ปลดล็อกบิลที่เคยคอนเฟิร์ม (confirm_locked) แล้วอัปเดตบิลใบนี้ให้ตรงกับเลขมิเตอร์ + การตั้งค่าปัจจุบันของห้อง
     * (ค่าเช่า, ค่าน้ำ, ค่าไฟ, ค่าบริการ/ส่วนลด) — ใช้กับปุ่ม "อัพเดทตามปัจจุบัน" ใน incomplete.blade
     * คืน true ถ้าปลดล็อกสำเร็จ
     */
    public static function unlock($billId): bool
    {
        $bill = RentBill::find($billId);
        if (!$bill || $bill->ref_status_id != 3 || !$bill->confirm_locked) {
            return false;
        }

        $bill->confirm_locked = 0;
        $bill->save();

        $room = $bill->room;
        if (!$room) {
            return true;
        }

        // โหลดบิลใหม่ทุกขั้น กัน relation/ยอดค้างจากขั้นก่อนหน้า (แบบเดียวกับ BillController::datatable)
        self::syncMeterIfChanged(RentBill::find($billId), $room);
        self::syncRentBill(RentBill::find($billId), $room);
        self::syncWaterBill(RentBill::find($billId), $room);
        // ข้ามห้องที่ยังไม่ตั้งราคาค่าไฟ กันยอดค่าไฟจากไฟล์ Excel (บิลนำเข้า) ถูกเขียนทับเป็น 0
        if ($room->ele_baht_per_unit > 0) {
            self::syncElectricityBill(RentBill::find($billId), $room);
        }
        self::syncBillServicesDiscounts(RentBill::find($billId));

        return true;
    }

    /**
     * อัปเดตรายการ "ค่าบริการ / ส่วนลด" ในบิลค่าเช่า "ไม่สมบูรณ์" ทุกใบของห้องนี้ ให้ตรงกับเมนูค่าบริการ-ส่วนลด
     * (room_has_services / room_has_discounts ของห้อง)
     *
     * เรียกหลังบันทึก/ลบ/แก้ไข ในเมนูค่าบริการ-ส่วนลด (SettingController) เท่านั้น
     * - แถวที่ผูกเมนูอยู่แล้ว (ref_service_id / ref_discount_id) → ปรับชื่อ+ราคาตามเมนู, ห้องไม่มีรายการนั้นแล้ว → ลบ
     * - แถวชื่อตรงกับเมนูแต่ยังไม่ผูก (พิมพ์เพิ่มเอง/นำเข้า Excel) → ผูกเข้ากับเมนูแทนการเพิ่มแถวใหม่ กันเก็บเงินซ้ำ
     *   ถ้ามีแถวชื่อเดียวกันเกิน 1 แถว เหลือไว้แถวเดียว
     * - ไม่ยุ่งกับบิลที่คอนเฟิร์มแล้ว (status != 3)
     * คืนจำนวนบิลที่อัปเดต
     */
    public static function syncServicesDiscounts($roomId): int
    {
        [$services, $discounts] = self::roomServicesDiscounts($roomId);

        $bills = RentBill::where('ref_type_id', 1)
                         ->where('ref_status_id', 3) // เฉพาะบิลไม่สมบูรณ์ (รวมบิลที่เคยคอนเฟิร์ม: ล็อกเฉพาะค่าไฟ)
                         ->where('ref_room_id', $roomId)
                         ->get();

        $updated = 0;
        foreach ($bills as $bill) {
            if (self::syncBillServicesDiscounts($bill, $services, $discounts)) {
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * ใส่ค่าบริการ/ส่วนลดของห้องตามเมนู ลงบิลไม่สมบูรณ์ 1 ใบ
     * ใช้ตอนสร้างบิลเดือนใหม่อัตโนมัติ (GenerateMonthlyRentBills) — แตะเฉพาะบิลใบใหม่ ไม่ยุ่งบิลเก่าของห้อง
     * คืน true ถ้ามีการอัปเดต
     */
    public static function syncBillServicesDiscounts($bill, $services = null, $discounts = null): bool
    {
        if (!$bill || $bill->ref_status_id != 3) {
            return false;
        }

        if ($services === null || $discounts === null) {
            [$services, $discounts] = self::roomServicesDiscounts($bill->ref_room_id);
        }

        $changed = self::syncBillItems($bill, $services, 'ref_service_id', 0, fn($r) => $r->service)
                 | self::syncBillItems($bill, $discounts, 'ref_discount_id', 1, fn($r) => $r->discount);

        if ($changed) {
            // ยอดรวมหัวบิล คิดใหม่จากรายการทั้งหมด (แบบเดียวกับ syncRent)
            $bill->load('payment_list');
            $bill->total = $bill->total_amount;
            $bill->save();
        }

        return (bool) $changed;
    }

    /** ค่าบริการ / ส่วนลด ที่ตั้งไว้ในเมนูของห้องนี้ (ข้ามรายการที่ถูกลบออกจากเมนูไปแล้ว) */
    private static function roomServicesDiscounts($roomId): array
    {
        return [
            RoomHasService::with('service')->where('ref_room_id', $roomId)->get()->filter(fn($r) => $r->service),
            RoomHasDiscount::with('discount')->where('ref_room_id', $roomId)->get()->filter(fn($r) => $r->discount),
        ];
    }

    /**
     * ใช้กับ syncServicesDiscounts: ทำให้แถวค่าบริการ (หรือส่วนลด) ในบิล 1 ใบตรงกับรายการของห้อง
     * $refColumn = ref_service_id | ref_discount_id, $discountFlag = 0 ค่าบริการ | 1 ส่วนลด
     * คืน true ถ้ามีการเปลี่ยนแปลง
     */
    private static function syncBillItems($bill, $roomItems, string $refColumn, int $discountFlag, callable $master): bool
    {
        $rows = PaymentList::where('ref_payment_id', $bill->id)
                           ->where('document_type', 1)
                           ->where('fine', 0)
                           ->where('discount', $discountFlag)
                           ->get();

        $changed = false;
        $keepIds = [];
        $doneIds = []; // แถวที่ใช้แล้วหรือลบไปแล้ว ไม่ให้ถูกหยิบซ้ำ

        foreach ($roomItems as $item) {
            $name  = $master($item)->name;
            $refId = $master($item)->id;

            // แถวที่ผูกเมนูนี้อยู่แล้ว ก่อน; ไม่มี → แถวชื่อตรงกันที่ยังไม่ผูก
            $candidates = $rows->where($refColumn, $refId)
                               ->merge($rows->whereNull('ref_service_id')->whereNull('ref_discount_id')->where('title', $name))
                               ->reject(fn($r) => in_array($r->id, $doneIds))
                               ->values();

            $row = $candidates->shift() ?? new PaymentList;

            // แถวชื่อซ้ำที่เหลือ = เก็บเงินซ้ำ → ลบ
            foreach ($candidates as $dup) {
                $dup->delete();
                $doneIds[] = $dup->id;
                $changed = true;
            }

            $row->ref_payment_id           = $bill->id;
            $row->document_type            = 1;
            $row->discount                 = $discountFlag;
            $row->title                    = $name;
            $row->price                    = $item->price;
            $row->{$refColumn}             = $refId;
            $row->new_list_from_incomplate = 0; // ผูกเมนูแล้ว ไม่ให้ incomplete_update ลบทิ้ง
            if ($row->isDirty()) {
                $row->save();
                $changed = true;
            }

            $keepIds[] = $row->id;
            $doneIds[] = $row->id;
        }

        // แถวที่ผูกเมนูแต่ห้องไม่มีรายการนั้นแล้ว → ลบ
        foreach ($rows->whereNotNull($refColumn)->reject(fn($r) => in_array($r->id, $keepIds)) as $row) {
            $row->delete();
            $changed = true;
        }

        return $changed;
    }

    /**
     * คิดยอด "ค่าไฟฟ้า (Electrical rate)" ในบิลค่าเช่า "ไม่สมบูรณ์" ทุกใบของห้องนี้ใหม่ ตามราคาค่าไฟปัจจุบันของห้อง
     * (กรณีบิลถูกสร้างก่อนตั้งราคาค่าไฟ → ค่าไฟในบิลเป็น 0)
     *
     * เรียกหลังแก้ราคาค่าไฟ (SettingController::electric_bill_update) เท่านั้น
     * - ใช้หน่วยที่อยู่ในบิล (previous_electricity_unit → unit ของรายการค่าไฟ) ไม่ดึงมิเตอร์ใหม่ เลขหน่วยในบิลคงเดิม
     * - ไม่ยุ่งกับบิลที่คอนเฟิร์มแล้ว (status != 3)
     * คืนจำนวนบิลที่อัปเดต
     */
    public static function syncElectricityRate($roomId): int
    {
        $room = Room::find($roomId);
        if (!$room) {
            return 0;
        }

        $bills = RentBill::where('ref_type_id', 1)
                         ->where('ref_status_id', 3) // เฉพาะบิลไม่สมบูรณ์
                         ->where('confirm_locked', 0) // ข้ามบิลที่เคยคอนเฟิร์มแล้วถูกยกเลิกใบแจ้งหนี้
                         ->where('ref_room_id', $roomId)
                         ->get();

        $updated = 0;
        foreach ($bills as $bill) {
            if (self::syncElectricityBill($bill, $room)) {
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * คิดยอดค่าไฟของบิลไม่สมบูรณ์ 1 ใบ = หน่วยในบิล × ราคาค่าไฟของห้อง (+ ขั้นต่ำ)
     * ใช้ทั้งตอนแก้ราคาค่าไฟ (syncElectricityRate) และตอนโหลดตารางหน้าบิล (BillController::datatable)
     * คืน true ถ้ามีการอัปเดต
     */
    public static function syncElectricityBill($bill, $room): bool
    {
        // บิลที่เคยคอนเฟิร์มแล้ว (confirm_locked) → ค่าไฟคงตามที่คอนเฟิร์มไว้ ไม่คิดใหม่
        if (!$bill || !$room || $bill->ref_status_id != 3 || $bill->confirm_locked) {
            return false;
        }

        $eleList = $bill->payment_electricity;
        if (!$eleList) {
            return false;
        }

        $usageEle  = max(0, (int) $eleList->unit - (int) $bill->previous_electricity_unit);
        $eleAmount = $room->ele_baht_per_unit * $usageEle;
        if ($room->how_to_cal_ele == 3 && $eleAmount < $room->minimum_ele_bill) { // ค่าไฟ: 3 = ขั้นต่ำเป็นจำนวนเงิน (ค่าน้ำใช้ 4)
            $eleAmount = $room->minimum_ele_bill;
        }

        if ($eleList->price == $eleAmount && $bill->electricity_amount == $eleAmount) {
            return false;
        }

        $eleList->price = $eleAmount;
        $eleList->save();

        // ยอดรวมหัวบิล คิดใหม่จากรายการทั้งหมด (แบบเดียวกับ syncRent)
        $bill->electricity_amount = $eleAmount;
        $bill->load('payment_list');
        $bill->total = $bill->total_amount;
        $bill->save();

        return true;
    }

    /**
     * คิดยอดค่าน้ำของบิลไม่สมบูรณ์ 1 ใบ = หน่วยในบิล × ราคาค่าน้ำของห้อง (+ ขั้นต่ำ)
     * ใช้ตอนโหลดตารางหน้าบิล (BillController::datatable)
     * - เฉพาะห้องที่ตั้งค่าน้ำแบบคิดตามจริง (3) / คิดตามจริงขั้นต่ำเป็นจำนวนเงิน (4) — ราคา 0 ก็คิดใหม่เป็น 0
     * คืน true ถ้ามีการอัปเดต
     */
    public static function syncWaterBill($bill, $room): bool
    {
        if (!$bill || !$room || $bill->ref_status_id != 3 || !in_array($room->how_to_cal_water, [3, 4])) {
            return false;
        }

        $waterList = $bill->payment_water;
        if (!$waterList) {
            return false;
        }

        $usageWater  = max(0, (int) $waterList->unit - (int) $bill->previous_water_unit);
        $waterAmount = $room->water_baht_per_unit * $usageWater;
        if ($room->how_to_cal_water == 4 && $waterAmount < $room->minimum_water_bill) {
            $waterAmount = $room->minimum_water_bill;
        }

        if ($waterList->price == $waterAmount && $bill->water_amount == $waterAmount) {
            return false;
        }

        $waterList->price = $waterAmount;
        $waterList->save();

        // ยอดรวมหัวบิล คิดใหม่จากรายการทั้งหมด (แบบเดียวกับ syncRent)
        $bill->water_amount = $waterAmount;
        $bill->load('payment_list');
        $bill->total = $bill->total_amount;
        $bill->save();

        return true;
    }
}
