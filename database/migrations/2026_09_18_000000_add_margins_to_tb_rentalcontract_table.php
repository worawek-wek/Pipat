<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ระยะขอบกระดาษของเอกสารสัญญาเช่า (หน่วย mm) ให้ตั้งค่าได้จากหน้า ตั้งค่า -> สัญญาเช่า
     * ค่าเริ่มต้น 20mm ทุกด้าน = ค่าเดิมที่ hard code ไว้ใน @page margin
     */
    public function up()
    {
        Schema::table('tb_rentalcontract', function (Blueprint $table) {
            $table->unsignedSmallInteger('margin_top')->default(20)->after('detail');
            $table->unsignedSmallInteger('margin_right')->default(20)->after('margin_top');
            $table->unsignedSmallInteger('margin_bottom')->default(20)->after('margin_right');
            $table->unsignedSmallInteger('margin_left')->default(20)->after('margin_bottom');
        });
    }

    public function down()
    {
        Schema::table('tb_rentalcontract', function (Blueprint $table) {
            $table->dropColumn(['margin_top', 'margin_right', 'margin_bottom', 'margin_left']);
        });
    }
};
