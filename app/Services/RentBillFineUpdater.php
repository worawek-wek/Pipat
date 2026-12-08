<?php

namespace App\Services;

use App\Models\PaymentList;
use App\Models\RentBill;
use Illuminate\Support\Facades\DB;

/**
 * คำนวณค่าปรับเกินชำระของบิลค่าเช่าที่ยังไม่ชำระ (ทุกสาขา) ให้เป็นของวันนี้
 * ย้ายมาจาก BillController::get_update_to_current_fine (logic เดิมทุกบรรทัด)
 *
 * เดิมรันทุกครั้งที่เปิดหน้าบิล/โหลดตาราง → วนบิล 3,000+ ใบทุกสาขาแล้วเขียน DB ทุกรอบ หน้าบิลช้ามาก
 * ตอนนี้รันจาก scheduler (bills:update-fines รายชั่วโมง) แทน — ค่าปรับคิดเป็นรายวันอยู่แล้ว
 */
class RentBillFineUpdater
{
    /**
     * @param array|null $roomIds null = บิลค้างชำระทุกใบทุกสาขา (scheduler) ; ส่ง id ห้อง = คิดเฉพาะห้องนั้น
     */
    public static function run(?array $roomIds = null): bool
    {
        DB::beginTransaction();

        try{
            // คิดค่าปรับเฉพาะบิล 7 = ค้างชำระ ที่ยังไม่มีการชำระเงินเลย
            // บิลที่มีใบเสร็จแล้ว (ที่ไม่ถูกยกเลิก: status 6) → ห้ามคิดค่าปรับเด็ดขาด แม้สถานะบิลยังเป็น 7
            $invoice = RentBill::where('ref_status_id', 7)->where('ref_type_id', 1)
                                ->whereDoesntHave('receipt', fn ($q) => $q->where('ref_status_id', '!=', 6))
                                ->when($roomIds !== null, fn ($q) => $q->whereIn('ref_room_id', $roomIds))
                                ->with(['receipt.payment_list_not_fine', 'room.floor.building'])->get();
            foreach($invoice as $inv){

                // คิดจากค่าที่บิลจำไว้ตอนกดคอนเฟิร์มเท่านั้น (RentBill::lockFineFromRoom) ไม่อ่านตั้งค่าห้อง
                // ยังไม่ได้จำ (บิลเก่าก่อนมีระบบนี้ ที่ยังไม่ได้เติมค่า) → ข้าม ไม่แตะ
                if ($inv->fine_per_day === null) {
                    continue;
                }

                static::applyFine($inv, date('Y-m-d'));
            }
            DB::commit();
            return true;
        } catch (\Exception $err) {
            DB::rollBack();
            return false;
        }
    }

    /**
     * คิดค่าปรับของบิล (จากค่าที่บิลจำไว้) นับถึงวันที่ $untilDate แล้วเขียนรายการค่าปรับ (payment_lists fine = 1)
     * ไม่มีค่าปรับ / ยังไม่ถึงวันเริ่มปรับ → ลบรายการค่าปรับเก่าที่ค้างอยู่ ; คืนยอดค่าปรับ
     */
    /**
     * จำนวนวันที่เกินชำระ + ยอดค่าปรับ ของบิล (จากค่าที่บิลจำไว้) นับถึงวันที่ $untilDate — คำนวณอย่างเดียว ไม่เขียน DB
     * วันเริ่มปรับ = fine_start_date, ค่าปรับเริ่มนับวันถัดไป (เริ่มปรับ 20/11 → 21/11 = 1 วัน)
     */
    public static function calc(RentBill $inv, string $untilDate): array
    {
        $days  = 0;
        $price = 0;
        if ($inv->fine_per_day > 0 && !empty($inv->fine_start_date)) {
            $startFineDate = date_create($inv->fine_start_date);
            $until         = date_create(date('Y-m-d', strtotime($untilDate)));
            if ($until > $startFineDate) {
                $days  = date_diff($startFineDate, $until)->days;
                $price = min($days * $inv->fine_per_day, $inv->fine_max);
            }
        }

        return ['days' => $days, 'price' => (int) $price];
    }

    /**
     * ค่าปรับที่ "จะเกิดขึ้น" ถ้ากดคอนเฟิร์มบิลนี้วันนี้ (ใช้แจ้งผู้ใช้ก่อนกดคอนเฟิร์ม) — ไม่เขียน DB
     * คิดจากตั้งค่าห้องตอนนี้ แบบเดียวกับที่คอนเฟิร์มจะจำไว้ในบิล (RentBill::lockFineFromRoom)
     */
    public static function preview(RentBill $bill, ?string $untilDate = null): array
    {
        if ($bill->ref_type_id != 1) {
            return ['days' => 0, 'price' => 0, 'due_date' => null];
        }
        $copy = clone $bill;
        $copy->lockFineFromRoom();

        return static::calc($copy, $untilDate ?: date('Y-m-d')) + ['due_date' => $copy->fine_start_date];
    }

    public static function applyFine(RentBill $inv, string $untilDate): int
    {
        $calc  = static::calc($inv, $untilDate);
        $price = $calc['price'];
        $title = $price > 0 ? "ค่าปรับ เกินชำระ ".$calc['days'].' วัน' : '';

        $fine = PaymentList::where('ref_payment_id', $inv->id)->where('document_type', 1)->where('fine', 1)->first();
        if ($price > 0) {
            if($fine){
                $pay_list = PaymentList::find($fine->id);
            }else{
                $pay_list = new PaymentList;
                $pay_list->ref_payment_id  =  $inv->id;
                $pay_list->document_type  =  1;
                $pay_list->fine  =  1;
            }
                $pay_list->title  =  $title;
                $pay_list->price  =  $price;
                $pay_list->save();
        } elseif ($fine) {
            // ยังไม่ถึงวันเริ่มปรับ / บิลนี้ไม่มีค่าปรับ → ไม่ควรมีรายการค่าปรับ
            // ลบค่าปรับเก่าที่ค้างอยู่ (เช่น เคยคิดไว้ก่อนเลื่อนวันเริ่มปรับ หรือก่อนยกเลิกแล้วคอนเฟิร์มใหม่)
            $fine->delete();
        }

        return (int) $price;
    }
}
