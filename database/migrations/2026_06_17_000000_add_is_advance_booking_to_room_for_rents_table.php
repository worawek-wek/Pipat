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
        Schema::table('room_for_rents', function (Blueprint $table) {
            // 0 = booking ปกติ / ผู้เช่าปัจจุบัน, 1 = จองล่วงหน้า (ยังมีผู้เช่าเดิมอยู่ ยังไม่ถึงคิว)
            // ไม่ใส่ unique index โดยตั้งใจ เพื่อให้อนาคตขยายเป็นจองซ้อนหลายชั้นได้โดยไม่ต้องแก้ schema
            $table->tinyInteger('is_advance_booking')->default(0)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_for_rents', function (Blueprint $table) {
            $table->dropColumn('is_advance_booking');
        });
    }
};
