<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ประวัติการย้ายห้อง (แสดงในแท็บสัญญาเช่า + พิมพ์ใบย้ายห้อง)
// SQL เดียวกันอยู่ที่ database/sql/2026-11-10_create_room_changes.sql (ใช้รันบน server)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_changes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('occupancy_id')->default(0)->index();
            $table->integer('ref_contract_id')->nullable();
            $table->integer('ref_room_for_rent_id')->nullable();
            $table->integer('ref_renter_id')->nullable();
            $table->integer('ref_old_room_id');
            $table->integer('ref_new_room_id');
            $table->date('change_date');
            $table->integer('ref_rent_bill_id')->nullable(); // บิลย้ายห้อง (rent_bills.ref_type_id = 8) — null เมื่อลบรายการออกหมด
            $table->integer('ref_receipt_id')->nullable();   // ใบเสร็จย้ายห้อง (receipts.ref_type_id = 8)
            $table->integer('ref_branch_id')->nullable();
            $table->integer('ref_user_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_changes');
    }
};
