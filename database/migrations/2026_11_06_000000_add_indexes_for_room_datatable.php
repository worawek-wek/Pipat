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
        // RoomController::datatable join ตารางเหล่านี้ด้วยคอลัมน์ที่ไม่มี index — query ละ ~5 วินาที (filter/ค้นหาหน้าห้องช้า)
        Schema::table('room_for_rents', function (Blueprint $table) {
            $table->index(['occupancy_id', 'status'], 'room_for_rents_occupancy_id_status_index');
            $table->index('ref_room_id', 'room_for_rents_ref_room_id_index');
        });
        Schema::table('rent_bills', function (Blueprint $table) {
            $table->index('ref_room_for_rent_id', 'rent_bills_ref_room_for_rent_id_index');
        });
        Schema::table('receipts', function (Blueprint $table) {
            $table->index('ref_rent_bill_id', 'receipts_ref_rent_bill_id_index');
        });
        Schema::table('contracts', function (Blueprint $table) {
            $table->index('occupancy_id', 'contracts_occupancy_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_for_rents', function (Blueprint $table) {
            $table->dropIndex('room_for_rents_occupancy_id_status_index');
            $table->dropIndex('room_for_rents_ref_room_id_index');
        });
        Schema::table('rent_bills', function (Blueprint $table) {
            $table->dropIndex('rent_bills_ref_room_for_rent_id_index');
        });
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropIndex('receipts_ref_rent_bill_id_index');
        });
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropIndex('contracts_occupancy_id_index');
        });
    }
};
