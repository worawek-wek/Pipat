<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ย้ายห้อง: เลขมิเตอร์เข้าพักห้องใหม่ (ใช้คิดบิลแรกของห้องใหม่) + เลขมิเตอร์เข้าพักเดิมในสัญญา (เก็บไว้เป็นประวัติ)
// SQL เดียวกันอยู่ที่ database/sql/2026-11-25_add_meters_to_room_changes.sql (ใช้รันบน server)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_changes', function (Blueprint $table) {
            $table->integer('water_meter_start')->nullable()->after('change_date');
            $table->integer('electricity_meter_start')->nullable()->after('water_meter_start');
            $table->integer('old_water_meter_start_living')->nullable()->after('electricity_meter_start');
            $table->integer('old_electricity_meter_start_living')->nullable()->after('old_water_meter_start_living');
        });
    }

    public function down(): void
    {
        Schema::table('room_changes', function (Blueprint $table) {
            $table->dropColumn(['water_meter_start', 'electricity_meter_start', 'old_water_meter_start_living', 'old_electricity_meter_start_living']);
        });
    }
};
