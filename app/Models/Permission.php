<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'permissions';

    /*
     * id ของแถวในตาราง permissions (ห้ามเปลี่ยนเลข ผูกกับข้อมูลในฐาน)
     * ใช้คู่กับ Gate 'permission' เช่น  @cannot('permission', \App\Models\Permission::BILL_VIEW)
     */

    // กลุ่ม 1 การเข้าถึง (เมนูใน sidebar)
    const MENU_DASHBOARD       = 1;
    const MENU_ROOM            = 2;
    const MENU_METER           = 3;
    const MENU_BILL            = 4;
    const MENU_INCOME_EXPENSES = 15;
    const MENU_ANALYSIS        = 16;
    const MENU_REPORT          = 17;
    const MENU_RENTER          = 18;
    const MENU_VEHICLE         = 19;
    const MENU_USER            = 71; // บุคลากร (เพิ่มทีหลัง id จึงต่อท้าย แต่แสดงระหว่าง ยานพาหนะ กับ บัญชี ดู DISPLAY_ORDER)
    const MENU_AUDIT           = 20;
    const MENU_SETTING         = 21;

    // กลุ่ม 2 บิลค่าเช่า
    const BILL_VIEW            = 22;
    const BILL_CONFIRM_PAYMENT = 23;
    const BILL_CANCEL_PAYMENT  = 24;
    const BILL_SEND            = 25;
    const BILL_EDIT            = 26;

    // กลุ่ม 4 ใบเสร็จรับเงินย้ายออก
    const MOVE_OUT_CONFIRM_PAYMENT = 30;
    const MOVE_OUT_CANCEL_PAYMENT  = 31;
    const MOVE_OUT_EDIT            = 32;

    // กลุ่ม 5 ใบเสร็จรับเงินค่าประกันห้อง
    const DEPOSIT_CONFIRM_PAYMENT = 33;
    const DEPOSIT_CANCEL_PAYMENT  = 34;
    const DEPOSIT_EDIT            = 35;
    const DEPOSIT_PAYMENT         = 70; // ชำระเงิน (แยกจากแก้ไขบิล: ปุ่มชำระใน deposit_form)

    // กลุ่ม 6 ใบเสร็จรับเงินจองรายเดือน (ค่าจอง)
    const BOOKING_CONFIRM_PAYMENT = 36;
    const BOOKING_EDIT            = 38;

    // กลุ่ม 8 จัดการห้องพัก
    const ROOM_CHANGE          = 42;
    const ROOM_MOVE_OUT_ESCAPE = 43;

    // กลุ่ม 10 การจองรายเดือน
    const BOOKING_VIEW = 45;

    // กลุ่ม 11 สัญญาเช่า
    const CONTRACT_VIEW      = 46;
    const CONTRACT_EDIT      = 47;
    const CONTRACT_TEXT_EDIT = 48;
    const CONTRACT_CREATE    = 69; // ทำสัญญาเช่า (แยกจากแก้ไข: บางคนทำสัญญาได้แต่แก้ไขไม่ได้)

    // กลุ่ม 12 จดมิเตอร์
    const METER_WATER       = 49;
    const METER_ELECTRICITY = 50;

    // กลุ่ม 14 รายรับ - รายจ่าย
    const INCOME_VIEW   = 53;
    const INCOME_EDIT   = 54;
    const EXPENSES_VIEW = 55;
    const EXPENSES_EDIT = 56;

    // กลุ่ม 15 ผู้เช่า
    const RENTER_VIEW = 57;
    const RENTER_EDIT = 58;

    // กลุ่ม 16 ตั้งค่าหอพัก
    const SETTING_DORM_INFO           = 59;
    const SETTING_MANAGE_BILL         = 60;
    const SETTING_RENTAL_CONTRACT     = 61;
    const SETTING_ROOM_LAYOUT         = 62;
    const SETTING_WATER_ELECTRIC_BILL = 63;
    const SETTING_ROOM_RENT           = 64;
    const SETTING_SERVICE_DISCOUNT    = 65;
    const SETTING_FINE                = 66;
    const SETTING_BANK                = 67;
    const SETTING_BLACKLIST           = 68;

    /*
     * สิทธิ์ที่ยังไม่มีฟีเจอร์รองรับในระบบ จึงยังไม่มีค่าคงที่ (ยกเว้นตัวที่ต้องใช้ใน default ตามตำแหน่ง):
     * 27-29 ใบเสร็จแรกเข้า, 37 ยกเลิกใบเสร็จค่าจอง, 39-41 ใบเสร็จจองรายวัน, 44 ดูการจองรายวัน, 51-52 แจ้งซ่อม
     */
    const DAILY_BOOKING_EDIT = 41;

    /**
     * สิทธิ์ที่ "ปิด" เป็นค่าเริ่มต้นตามตำแหน่ง ตัวที่ไม่อยู่ในรายการ = เปิด
     * ใช้ตอนเพิ่มบุคลากรเข้าสาขา และตอนเปลี่ยนตำแหน่งเป็นตำแหน่งนั้น
     * ตำแหน่งที่ไม่อยู่ในนี้ = เปิดทุกสิทธิ์ (พฤติกรรมเดิม)
     *
     * ต้องตรงกับ DEFAULT_REVOKED_BY_POSITION ฝั่ง JS ใน user/view.blade.php (ส่งไปจากตัวนี้ ไม่ได้เขียนซ้ำ)
     */
    const DEFAULT_REVOKED_BY_POSITION = [
        Position::EMPLOYEE => [
            // การเข้าถึง
            self::MENU_USER,
            self::MENU_AUDIT,
            self::MENU_SETTING,
            // บิลค่าเช่า
            self::BILL_SEND,
            self::BILL_EDIT,
            // ใบเสร็จรับเงินย้ายออก: เปิดทั้งหมด (ยืนยัน / ยกเลิก / แก้ไขบิล)
            self::DEPOSIT_EDIT,
            self::BOOKING_EDIT,
            self::DAILY_BOOKING_EDIT,
            self::CONTRACT_EDIT,
            self::CONTRACT_TEXT_EDIT,
            self::RENTER_EDIT,
            self::SETTING_DORM_INFO,
            self::SETTING_MANAGE_BILL,
            self::SETTING_RENTAL_CONTRACT,
            self::SETTING_ROOM_LAYOUT,
            self::SETTING_WATER_ELECTRIC_BILL,
            self::SETTING_ROOM_RENT,
            self::SETTING_SERVICE_DISCOUNT,
            self::SETTING_FINE,
            self::SETTING_BANK,
            self::SETTING_BLACKLIST,
        ],
    ];

    /**
     * ลำดับแสดงในหน้า Permission ของบุคลากร ปกติเรียงตาม id
     * สิทธิ์ที่เพิ่มทีหลัง (id ต่อท้าย) แต่ต้องแสดงแทรกกลางกลุ่ม ให้กำหนดลำดับแทน id ที่นี่
     */
    const DISPLAY_ORDER = [
        self::MENU_USER => 19.5, // ระหว่าง ยานพาหนะ (19) กับ บัญชี (20)
    ];

    /** ใช้กับ query ที่มีคอลัมน์ id ของ permission เช่น orderByRaw(Permission::display_order_sql('ref_permission_id')) */
    public static function display_order_sql($column)
    {
        $cases = '';
        foreach (self::DISPLAY_ORDER as $id => $order) {
            $cases .= ' WHEN '.(int) $id.' THEN '.(float) $order;
        }

        return $cases === '' ? $column : 'CASE '.$column.$cases.' ELSE '.$column.' END';
    }

    public static function default_revoked_for_position($position_id)
    {
        return self::DEFAULT_REVOKED_BY_POSITION[$position_id] ?? [];
    }

    /** สิทธิ์ยืนยันการชำระเงินตามประเภทใบเสร็จ (receipts.ref_type_id) ที่ไม่อยู่ในนี้ใช้สิทธิ์ของบิลค่าเช่า */
    const CONFIRM_PAYMENT_BY_RECEIPT_TYPE = [
        2 => self::DEPOSIT_CONFIRM_PAYMENT,
        3 => self::BOOKING_CONFIRM_PAYMENT,
    ];

    public static function confirm_payment_for_receipt_type($ref_type_id)
    {
        return self::CONFIRM_PAYMENT_BY_RECEIPT_TYPE[$ref_type_id] ?? self::BILL_CONFIRM_PAYMENT;
    }
}
