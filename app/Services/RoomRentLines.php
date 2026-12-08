<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\PaymentList;

/**
 * รายการค่าเช่าในบิลค่าเช่า แยกตามเมนูตั้งค่า > ค่าเช่าห้อง
 *  - "ค่าเช่าห้อง (Room rate) ..." (ชื่อเดิม) = rooms.rent (เอาเสมอ)
 *  - "ค่าเช่าเฟอร์นิเจอร์"                  = rooms.furniture_rental (เพิ่มเฉพาะเมื่อ > 0 และสัญญาเลือกเอา)
 *  - "ค่าเช่าแอร์"                         = rooms.air_rental       (เพิ่มเฉพาะเมื่อ > 0 และสัญญาเลือกเอา)
 * ผู้เช่าเลือกได้ว่าจะเอาเฟอร์นิเจอร์/แอร์ไหม (contracts.use_furniture_rental / use_air_rental)
 * ไม่เอา → ยอดในบิล = 0 แต่ยอดที่ห้อง (เมนูตั้งค่าค่าเช่าห้อง) คงเดิม
 * ในบิลรวมเป็นบรรทัดเดียว "ค่าเช่าห้อง (Room rate) ..." = rent + เฟอร์นิเจอร์/แอร์ ที่เลือกเอา (create / IncompleteBillSync::syncRentBill)
 * ชื่อ FURNITURE / AIR ยังใช้ระบุบรรทัดแยกของบิลเก่า
 */
class RoomRentLines
{
    const FURNITURE = 'ค่าเช่าเฟอร์นิเจอร์';
    const AIR       = 'ค่าเช่าแอร์';

    /** รายการที่ผู้เช่าเลือกได้: [key ฟอร์ม/คอลัมน์ยอดที่ห้อง => [ชื่อรายการ, คอลัมน์ที่สัญญา]] */
    const ITEMS = [
        'furniture_rental' => [self::FURNITURE, 'use_furniture_rental'],
        'air_rental'       => [self::AIR,       'use_air_rental'],
    ];

    /**
     * [ชื่อรายการ => ยอดที่ออกบิล] ของรายการเสริม (เฟอร์นิเจอร์ / แอร์)
     * $contract = สัญญาของบิลนั้น ; ไม่ส่ง → สัญญาปัจจุบันของห้อง ; ไม่มีสัญญา → เอาทุกรายการ
     */
    public static function extras($room, $contract = null): array
    {
        $contract = $contract ?: $room->contract;
        $extras = [];
        foreach (self::ITEMS as $field => [$title, $useColumn]) {
            $extras[$title] = self::uses($contract, $useColumn) ? (float) $room->{$field} : 0.0;
        }
        return $extras;
    }

    /** สัญญานี้เอารายการนี้ไหม (ไม่มีสัญญา / คอลัมน์ยังไม่มีค่า → เอา) */
    public static function uses($contract, string $useColumn): bool
    {
        return !$contract || $contract->{$useColumn} === null || (bool) $contract->{$useColumn};
    }

    /** ค่าเช่ารวมที่ออกบิล = ค่าเช่าห้อง + รายการเสริมที่สัญญาเลือกเอา */
    public static function total($room, $contract = null): float
    {
        return (float) $room->rent + array_sum(self::extras($room, $contract));
    }

    /** สัญญาของบิล (ref_contract_id) ; บิลไม่ได้ผูกสัญญา → สัญญาปัจจุบันของห้อง */
    public static function contractOfBill($bill, $room)
    {
        return ($bill->ref_contract_id ? Contract::find($bill->ref_contract_id) : null) ?: $room->contract;
    }

    /**
     * สร้างรายการค่าเช่าในบิล: บรรทัดเดียว "ค่าเช่าห้อง (Room rate) ..." = ค่าเช่าห้อง + เฟอร์นิเจอร์/แอร์ ที่สัญญาเลือกเอา
     * (ไม่แยกบรรทัดเฟอร์นิเจอร์/แอร์ในบิล)
     */
    public static function create($billId, $room, string $rentTitle, $contract = null): void
    {
        $pay = new PaymentList;
        $pay->title          = $rentTitle;
        $pay->price          = self::total($room, $contract);
        $pay->ref_payment_id = $billId;
        $pay->document_type  = 1;
        $pay->save();
    }
}
