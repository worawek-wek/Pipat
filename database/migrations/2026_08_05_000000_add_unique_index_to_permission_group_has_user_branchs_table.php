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
        Schema::table('permission_group_has_user_branchs', function (Blueprint $table) {
            // 1 คน + 1 สาขา + 1 permission ต้องมีได้แถวเดียวเท่านั้น
            // เคยมีเคสลูปสร้างสิทธิ์ถูกรันซ้ำในวินาทีเดียวกัน ทำให้ user 1 สาขา 12 มี 116 แถวแทน 58
            // ใส่ unique เพื่อให้การรันซ้ำพังดัง ๆ แทนที่จะเขียนซ้ำเงียบ ๆ
            $table->unique(
                ['ref_user_id', 'ref_branch_id', 'ref_permission_id'],
                'pghub_user_branch_permission_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permission_group_has_user_branchs', function (Blueprint $table) {
            $table->dropUnique('pghub_user_branch_permission_unique');
        });
    }
};
