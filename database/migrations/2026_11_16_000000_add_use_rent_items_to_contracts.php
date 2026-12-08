<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ผู้เช่าเลือกได้ว่าจะเอารายการ ค่าเช่าเฟอร์นิเจอร์ / ค่าเช่าแอร์ ในบิลค่าเช่าหรือไม่ (ค่าเช่าห้องเอาเสมอ)
 * เก็บที่สัญญา = default ของทุกเดือนของผู้เช่ารายนี้ ; ยอดเงินยังอยู่ที่ rooms.furniture_rental / air_rental ไม่ถูกแก้เป็น 0
 * ค่าเริ่มต้น 1 = เอา (สัญญาเดิมทั้งหมดออกบิลเหมือนเดิม)
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->boolean('use_furniture_rental')->default(1)->after('electricity_meter_start_living');
            $table->boolean('use_air_rental')->default(1)->after('use_furniture_rental');
        });
    }

    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['use_furniture_rental', 'use_air_rental']);
        });
    }
};
