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
        // ลบชั้น/ตึก จากหน้า setting/room-layout = soft delete (ข้อมูลของห้องในชั้น/ตึกยังอยู่)
        Schema::table('floors', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('buildings', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('floors', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
