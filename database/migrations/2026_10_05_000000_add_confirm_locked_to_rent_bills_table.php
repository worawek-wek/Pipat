<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rent_bills', function (Blueprint $table) {
            // 1 = บิลที่คอนเฟิร์มแล้วถูก "ยกเลิกใบแจ้งหนี้" กลับมาเป็นไม่สมบูรณ์ (status 3)
            // → IncompleteBillSync ไม่อัปเดตรายการ/ยอด ให้คงตามที่คอนเฟิร์มไว้
            $table->tinyInteger('confirm_locked')->default(0)->after('ref_status_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rent_bills', function (Blueprint $table) {
            $table->dropColumn('confirm_locked');
        });
    }
};
