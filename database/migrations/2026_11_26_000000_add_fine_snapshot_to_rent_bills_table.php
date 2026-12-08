<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * การคิดค่าปรับที่บิล "จำ" ไว้ตอนกดคอนเฟิร์ม (RentBill::lockFineFromRoom)
     * แก้ตั้งค่าค่าปรับของห้องทีหลัง → มีผลกับบิลที่คอนเฟิร์มหลังจากนั้นเท่านั้น
     * ยกเลิกใบแจ้งหนี้ → ล้างเป็น NULL แล้วจำใหม่ตอนคอนเฟิร์มใหม่
     * NULL = ยังไม่จำ → RentBillFineUpdater ข้าม ไม่คิดค่าปรับ
     *
     * SQL สำหรับรันเองบน server (1) เพิ่มคอลัมน์:
     *   ALTER TABLE rent_bills
     *     ADD fine_start_date DATE NULL AFTER confirm_locked,
     *     ADD fine_per_day INT NULL AFTER fine_start_date,
     *     ADD fine_max INT NULL AFTER fine_per_day;
     *
     * (2) เติมค่าให้บิลค้างชำระที่คอนเฟิร์มไปก่อนมีระบบนี้ (ใช้ตั้งค่าห้อง ณ ตอนรัน, กติกาเดียวกับ lockFineFromRoom):
     *   UPDATE rent_bills b JOIN rooms r ON r.id = b.ref_room_id
     *   SET b.fine_start_date = IF(r.start_fine_day > 0,
     *         DATE_ADD(DATE_ADD(MAKEDATE(b.year, 1), INTERVAL b.month MONTH),
     *                  INTERVAL LEAST(r.start_fine_day, DAY(LAST_DAY(DATE_ADD(MAKEDATE(b.year, 1), INTERVAL b.month MONTH)))) - 1 DAY),
     *         NULL),
     *       b.fine_per_day = IF(r.fine_day > 0 AND r.start_fine_day > 0, r.fine_day, 0),
     *       b.fine_max = IF(r.maximum_fine > 0, r.maximum_fine,
     *         DAY(LAST_DAY(DATE_ADD(MAKEDATE(b.year, 1), INTERVAL b.month - 1 MONTH))) * r.fine_day)
     *   WHERE b.ref_type_id = 1 AND b.ref_status_id = 7 AND b.fine_per_day IS NULL;
     */
    public function up(): void
    {
        Schema::table('rent_bills', function (Blueprint $table) {
            $table->date('fine_start_date')->nullable()->after('confirm_locked'); // วันที่เริ่มนับวันเกินชำระ
            $table->integer('fine_per_day')->nullable()->after('fine_start_date'); // ค่าปรับต่อวัน
            $table->integer('fine_max')->nullable()->after('fine_per_day');        // เพดานค่าปรับ
        });
    }

    public function down(): void
    {
        Schema::table('rent_bills', function (Blueprint $table) {
            $table->dropColumn(['fine_start_date', 'fine_per_day', 'fine_max']);
        });
    }
};
