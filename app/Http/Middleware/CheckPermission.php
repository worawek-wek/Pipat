<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * บังคับสิทธิ์ฝั่งเซิร์ฟเวอร์ ระดับ route
 *
 * เดิมระบบซ่อนเมนูใน sidebar อย่างเดียว (inc_sidemenu.blade.php) แต่ไม่มีอะไรกันการพิมพ์ URL เข้าไปตรง ๆ
 * middleware ตัวนี้ใช้ความหมายเดียวกับ Gate 'permission' (AuthServiceProvider)
 * คือบล็อกเฉพาะเมื่อมีแถวสิทธิ์และ status = 0 ถ้ายังไม่มีแถวสิทธิ์ = ปล่อยผ่าน
 *
 * ขอบเขต: ตัดสินจาก route + ค่าที่ส่งมาใน request เท่านั้น
 * ถ้าต้องดูข้อมูลในฐานก่อนถึงจะรู้ว่าใช้สิทธิ์ไหน (เช่น ประเภทของใบเสร็จที่ยืนยัน) ให้เช็คใน controller ด้วย $this->authorize()
 */
class CheckPermission
{
    /**
     * prefix ของ URL -> สิทธิ์ของเมนู
     * ค่าทั้งหมดถอดมาจาก href ใน inc_sidemenu.blade.php ตรง ๆ
     * path หนึ่งอาจโดนหลายตัว (เช่น setting/fine = ค่าปรับ + ตั้งค่าหอพักที่เป็นเมนูแม่)
     */
    private const PERMISSION_BY_PREFIX = [
        'setting/dorm-info'           => Permission::SETTING_DORM_INFO,
        'setting/manage-bill'         => Permission::SETTING_MANAGE_BILL,
        'setting/rental-contract'     => Permission::SETTING_RENTAL_CONTRACT,
        'setting/room-layout'         => Permission::SETTING_ROOM_LAYOUT,
        'setting/water-electric-bill' => Permission::SETTING_WATER_ELECTRIC_BILL,
        'setting/room-rent'           => Permission::SETTING_ROOM_RENT,
        'setting/service-discount'    => Permission::SETTING_SERVICE_DISCOUNT,
        'setting/fine'                => Permission::SETTING_FINE,
        'setting/bank'                => Permission::SETTING_BANK,
        'setting/blacklist'           => Permission::SETTING_BLACKLIST,
        'setting'                     => Permission::MENU_SETTING,
        'dashboard'                   => Permission::MENU_DASHBOARD,
        'room'                        => Permission::MENU_ROOM,
        'meter'                       => Permission::MENU_METER,
        'bill'                        => Permission::MENU_BILL,
        'income-expenses'             => Permission::MENU_INCOME_EXPENSES,
        'analysis'                    => Permission::MENU_ANALYSIS,
        'report'                      => Permission::MENU_REPORT,
        'renter'                      => Permission::MENU_RENTER,
        'vehicle'                     => Permission::MENU_VEHICLE,
        'user'                        => Permission::MENU_USER,   // หน้า/เพิ่ม/แก้ไข/เปลี่ยนตำแหน่งบุคลากร (reset-password อยู่นอกกลุ่ม middleware นี้)
        'audit'                       => Permission::MENU_AUDIT,
    ];

    /**
     * URL ที่ขึ้นต้นด้วย prefix ข้างบนแต่ "ไม่ใช่" ของเมนูนั้น จึงต้องยกเว้น
     *
     * - setting/user      = จัดการบุคลากร ไม่ใช่เมนูตั้งค่าหอพัก
     * - room/set_branch   = ปุ่มสลับสาขา ไม่ใช่เมนูผังห้อง และสำคัญมาก:
     *                       ตอนกดสลับ session ยังเป็น "สาขาเดิม" อยู่ ถ้าเอาสิทธิ์สาขาเดิมมาตัดสิน
     *                       คนที่ถูกปิดผังห้องในสาขาเดิมจะย้ายออกจากสาขานั้นไม่ได้เลย
     */
    private const EXCLUDED_PREFIXES = [
        'setting/user',
        'room/set_branch',
        'dashboard/{branch_id}',
    ];

    /**
     * สิทธิ์ระดับ "ปุ่ม" -> 'METHOD uri' => สิทธิ์ (ตัวเดียวหรือหลายตัว ต้องมีครบทุกตัว)
     *
     * ที่มาของ map: ไล่จากปุ่มที่ blade ซ่อน/ปิดด้วยสิทธิ์นั้น ๆ แล้วตามไปว่ามันยิงไป endpoint ไหน
     * ตัวที่ตามรอยจากหน้าจอได้ตรง ๆ ทำเครื่องหมาย [ยืนยันจาก UI]
     * ตัวที่อนุมานจากชื่อ endpoint ทำเครื่องหมาย [อนุมาน] — ตรวจแล้วปรับได้ที่นี่จุดเดียว
     *
     * ตัวที่ขึ้นกับค่าใน request (ประเภทรายรับ/รายจ่าย, ประเภทการย้ายออก ฯลฯ) อยู่ใน action_permissions_for()
     */
    private const PERMISSION_BY_ACTION = [
        // ---- บิลค่าเช่า ----
        'GET bill/{id}'                            => Permission::BILL_VIEW,             // [ยืนยันจาก UI] bill/table.blade กดการ์ดเพื่อดูบิล
        'GET bill/{id}/{overdue}'                  => Permission::BILL_VIEW,             // [อนุมาน] หน้าเดียวกันแบบค้างชำระ
        'GET bill/get-room-rent-bill/{id}'         => Permission::BILL_VIEW,             // [อนุมาน]
        'GET bill/waiting-for-confirmation'        => Permission::BILL_VIEW,             // [ยืนยันจาก UI] ปุ่มรายละเอียด การ์ดรอคอนเฟิร์ม
        'GET bill/confirmation'                    => Permission::BILL_VIEW,             // [ยืนยันจาก UI] ปุ่มรายละเอียด การ์ดยอดในบัญชี
        'GET bill/export/excel'                    => Permission::BILL_VIEW,             // [ยืนยันจาก UI] ดาวน์โหลด Excel
        'GET bill/export/excel-summary'            => Permission::BILL_VIEW,             // [ยืนยันจาก UI] ดาวน์โหลด Excel สรุป
        'GET pdf/invoice/{invoice_id}'             => Permission::BILL_VIEW,             // [ยืนยันจาก UI] พิมพ์ใบแจ้งหนี้
        'GET pdf/invoice_all/{invoice_id}'         => Permission::BILL_VIEW,             // [ยืนยันจาก UI] พิมพ์หลายห้อง
        'GET pdf/invoice-bill-all/{invoice_id}'    => Permission::BILL_VIEW,             // [ยืนยันจาก UI] พิมพ์ใบสรุปบิล
        'POST bill/payment_bill'                   => Permission::BILL_CONFIRM_PAYMENT,  // [ยืนยันจาก UI] ปุ่มชำระเงิน
        // POST bill/change_status_bill_receipt ขึ้นกับประเภทใบเสร็จ -> เช็คใน BillController
        // POST bill/change_status_bill/{invoice_id} ขึ้นกับ status ที่ส่งมา -> action_permissions_for()
        'POST bill/change_status_bill_invoice'     => Permission::BILL_CONFIRM_PAYMENT,  // [อนุมาน]
        'POST room/receipt/all'                    => Permission::BILL_CONFIRM_PAYMENT,  // [ยืนยันจาก UI] โมดัลชำระเงินหลายห้องในหน้าบิล
        'POST bill/delete-receipt/{receipt_id}'    => Permission::BILL_CANCEL_PAYMENT,   // [อนุมาน] ยกเลิกใบเสร็จ
        'POST room/cancel-receipt/{receipt_id}'    => Permission::BILL_CANCEL_PAYMENT,   // [ยืนยันจาก UI] ปุ่มยกเลิกใบเสร็จใน payment.blade
        'POST bill/confirm-bill-all'               => Permission::BILL_SEND,             // [อนุมาน] คอนเฟิร์มบิลทั้งหมด
        'POST bill/delete-bill-item'               => Permission::BILL_EDIT,             // [ยืนยันจาก UI] ปุ่มลบรายการใน incomplete.blade
        'POST bill/unlock-bill-sync/{invoice_id}'  => Permission::BILL_EDIT,             // [ยืนยันจาก UI] ปุ่มอัพเดทตามปัจจุบันใน incomplete.blade

        // ---- ใบเสร็จรับเงินย้ายออก ----
        'POST room/payment-receipt-move-out-bill'  => Permission::MOVE_OUT_CONFIRM_PAYMENT, // [อนุมาน] ยืนยันการชำระเงิน
        'POST room/cancel-move-out-receipt/{receipt_id}' => Permission::MOVE_OUT_CANCEL_PAYMENT, // [อนุมาน] ยกเลิกการชำระเงิน
        'POST room/save-move-out-receipt'          => Permission::MOVE_OUT_EDIT,         // [ยืนยันจาก UI] ฟอร์ม move-out-form-receipt
        'POST room/update-deposit-refund'          => Permission::MOVE_OUT_EDIT,         // [อนุมาน] อยู่ในฟอร์มเดียวกัน

        // ---- ย้ายออกกรณีผู้เช่าหนี (แท็บ "ผู้เช่าหนี" ใน room/move-out.blade) ----
        'GET room/move-out-detail-bad-debt-bill/{room_id}' => Permission::ROOM_MOVE_OUT_ESCAPE, // [ยืนยันจาก UI]
        'GET room/move-out-form-bad-debt-bill/{room_id}'   => Permission::ROOM_MOVE_OUT_ESCAPE, // [ยืนยันจาก UI]
        'POST room/save-move-out-bad-debt-bill'    => [Permission::MOVE_OUT_EDIT, Permission::ROOM_MOVE_OUT_ESCAPE], // [ยืนยันจาก UI] ฟอร์ม move-out-form-bad-debt-bill

        // ---- ใบเสร็จรับเงินค่าประกันห้อง ----
        'POST room/cancel-deposit-receipt/{receipt_id}' => Permission::DEPOSIT_CANCEL_PAYMENT, // [อนุมาน] ยกเลิกการชำระเงิน
        'POST room/receipt'                        => Permission::DEPOSIT_PAYMENT,       // [ยืนยันจาก UI] ปุ่มชำระของ deposit_form

        // ---- ใบเสร็จรับเงินจองรายเดือน ----
        'POST room/move-out-form-all'              => Permission::BOOKING_EDIT,          // [ยืนยันจาก UI] ฟอร์ม move_out_form_all ในหน้าผังห้อง

        // ---- การจองรายเดือน ----
        'GET report/monthly-booking'               => Permission::BOOKING_VIEW,          // [ยืนยันจาก UI] เมนูรายงาน > การจองรายเดือน
        'GET report/monthly-booking/datatable'     => Permission::BOOKING_VIEW,
        'GET report/monthly-booking/excel'         => Permission::BOOKING_VIEW,
        'GET pdf/report/monthly-booking'           => Permission::BOOKING_VIEW,

        // ---- จัดการห้องพัก ----
        'POST room/change_room/{old}/{new}'        => Permission::ROOM_CHANGE,           // [ยืนยันจาก UI] ปุ่มย้ายห้องใน room/view
        'GET room/change-room-form/{old}/{new}'   => Permission::ROOM_CHANGE,           // ย้ายห้อง ขั้นที่ 2 (ฟอร์มใบเสร็จย้ายห้อง)
        'POST room/change-room-submit'             => Permission::ROOM_CHANGE,           // ย้ายห้อง ขั้นที่ 3 (ชำระเงิน + ย้ายห้อง)

        // ---- สัญญาเช่า ----
        'GET room/get-room-rental-contract/{id}'   => Permission::CONTRACT_VIEW,         // [ยืนยันจาก UI] แท็บสัญญาเช่าใน room/view
        'GET room/get-room-detail-contract/{id}'   => Permission::CONTRACT_VIEW,         // [อนุมาน]
        'GET room/print-rental-contract/{id}'      => Permission::CONTRACT_VIEW,         // [อนุมาน]
        'POST room/insert_contract'                => Permission::CONTRACT_CREATE,       // [ยืนยันจาก UI] ปุ่มบันทึกสัญญาใน room/view + โมดัลทำสัญญาเช่าหลายห้อง
        'POST room/update_contract/{id}'           => Permission::CONTRACT_EDIT,         // [อนุมาน]
        'POST setting/rental-contract'             => Permission::CONTRACT_TEXT_EDIT,    // [ยืนยันจาก UI] ปุ่มบันทึกแก้ไขในหน้าตั้งค่าสัญญาเช่า

        // ---- จดมิเตอร์ ----
        'POST meter/water_unit'                    => Permission::METER_WATER,           // [ยืนยันจาก UI] ช่องกรอกหน่วยน้ำถูกทำ readonly ด้วยสิทธิ์นี้
        'POST meter/change-meter/water/{id}'       => Permission::METER_WATER,           // [อนุมาน]
        'POST meter/change-meter/electricity/{id}' => Permission::METER_ELECTRICITY,     // [อนุมาน] คู่ของฝั่งน้ำ

        // ---- ผู้เช่า ----
        'GET renter/current/datatable'             => Permission::RENTER_VIEW,           // [อนุมาน] ดูข้อมูลผู้เช่า
        'GET renter/old/datatable'                 => Permission::RENTER_VIEW,           // [อนุมาน]
        'POST room/insert-or-update-renter'        => Permission::RENTER_EDIT,           // [ยืนยันจาก UI] บล็อกผู้เช่าใน room/view ถูกซ่อนด้วยสิทธิ์นี้

        // ---- รายรับ-รายจ่าย: แก้ไขรายจ่ายที่เพิ่มจากฟอร์มรายจ่าย ----
        'GET income-expenses/{id}/edit-data'       => Permission::EXPENSES_EDIT,
        'POST income-expenses/{id}/update'         => Permission::EXPENSES_EDIT,

        // ---- บุคลากร ---- (setting/user ถูกยกเว้นจากเมนูตั้งค่าหอพักใน EXCLUDED_PREFIXES จึงต้องผูกที่นี่)
        'DELETE setting/user/{id}'                 => Permission::MENU_USER,             // [ยืนยันจาก UI] ปุ่มลบบุคลากรออกจากสาขาใน user/index
    ];

    public function handle(Request $request, Closure $next)
    {
        // เทียบกับ "รูปแบบ" ของ route (เช่น dashboard/{branch_id}) ไม่ใช่ path ที่ผู้ใช้พิมพ์มา (dashboard/4)
        // เพราะปุ่มสลับสาขาบางตัวเป็น wildcard ถ้าเทียบ path ดิบจะแยกออกจากเมนูปกติไม่ได้
        $route = $request->route();
        $target = $route ? $route->uri() : $request->path();

        $required = array_merge(
            $this->permissions_for($target),
            $this->action_permissions_for($request, $target)
        );

        if ($required && $this->denies_any($required)) {
            throw new AuthorizationException('คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        }

        return $next($request);
    }

    private function denies_any(array $required)
    {
        foreach (array_unique($required) as $permission_id) {
            if (Gate::denies('permission', $permission_id)) {
                return true;
            }
        }

        return false;
    }

    /** สิทธิ์ระดับปุ่มของ request นี้ */
    private function action_permissions_for(Request $request, $target)
    {
        $key = $request->method().' '.trim($target, '/');

        switch ($key) {
            // endpoint เดียวใช้ทั้ง "ส่งบิล" และ "แก้ไขบิล" แยกด้วยค่า {submit} ที่ปุ่มส่งมา
            // ปุ่มคอนเฟิร์มใน incomplete.blade ส่ง value="approve"
            case 'POST bill/incomplete_update/{submit}':
                return [$request->route('submit') === 'approve' ? Permission::BILL_SEND : Permission::BILL_EDIT];

            // เปลี่ยนสถานะใบแจ้งหนี้: 3 = ยกเลิกใบแจ้งหนี้ (payment.blade), 7 = คอนเฟิร์มบิล (invoice.blade)
            case 'POST bill/change_status_bill/{invoice_id}':
                $status = $request->input('status');
                if ($status == 3) {
                    return [Permission::BILL_EDIT];
                }

                return [$status == 7 ? Permission::BILL_SEND : Permission::BILL_CONFIRM_PAYMENT];

            // ฟอร์มเพิ่มรายรับ/เพิ่มรายจ่าย ยิงมาที่เดียวกัน แยกด้วย hidden input type (1 = รายรับ, 2 = รายจ่าย)
            case 'POST income-expenses':
                return [$request->input('type') == 2 ? Permission::EXPENSES_EDIT : Permission::INCOME_EDIT];

            // ย้ายออก: move_out_type = 2 คือกรณีผู้เช่าหนี (ขึ้นบัญชีดำ + ออกบิลหนี้สูญ)
            case 'POST room/move-out-submit':
                return $request->input('move_out_type') == 2 ? [Permission::ROOM_MOVE_OUT_ESCAPE] : [];

            // ย้ายออกหลายห้อง: controller รวม room[*] กับ insert_single แล้วส่งต่อ move_out_submit ทีละห้อง
            case 'POST room/move-out-form-all':
                $types = array_merge(
                    [data_get($request->input('insert_single'), 'move_out_type')],
                    data_get((array) $request->input('room'), '*.move_out_type', [])
                );

                return array_merge(
                    (array) self::PERMISSION_BY_ACTION[$key],
                    in_array(2, $types) ? [Permission::ROOM_MOVE_OUT_ESCAPE] : []
                );
        }

        return isset(self::PERMISSION_BY_ACTION[$key]) ? (array) self::PERMISSION_BY_ACTION[$key] : [];
    }

    /**
     * คืนสิทธิ์ "ทุกตัว" ที่คุม path นี้
     *
     * /setting/fine จะได้ทั้ง ค่าปรับ และ ตั้งค่าหอพัก (เมนูแม่)
     * เพราะใน sidebar ถ้าเมนูแม่ถูกซ่อน เมนูย่อยจะหายไปทั้งกลุ่ม ต้องบล็อกให้ตรงกัน
     */
    private function permissions_for($path)
    {
        $path = trim($path, '/');

        foreach (self::EXCLUDED_PREFIXES as $excluded) {
            if ($this->starts_with_segment($path, $excluded)) {
                return [];
            }
        }

        $required = [];
        foreach (self::PERMISSION_BY_PREFIX as $prefix => $permission_id) {
            if ($this->starts_with_segment($path, $prefix)) {
                $required[] = $permission_id;
            }
        }

        return $required;
    }

    /** ต้องตรงทั้ง segment ไม่ใช่แค่ขึ้นต้นด้วยตัวอักษรเดียวกัน (กัน "room" ไปจับ "roommate") */
    private function starts_with_segment($path, $prefix)
    {
        return $path === $prefix || strpos($path, $prefix.'/') === 0;
    }
}
