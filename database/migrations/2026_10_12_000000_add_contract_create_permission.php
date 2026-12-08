<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const GROUP_CONTRACT = 11;

    /**
     * เพิ่มสิทธิ์ "ทำสัญญาเช่า" แยกออกจาก "แก้ไขสัญญาเช่า" (เดิมทั้งทำสัญญาและแก้ไขใช้สิทธิ์แก้ไขตัวเดียว)
     *
     * หน้า Permission ของบุคลากรแสดงเฉพาะสิทธิ์ที่มีแถวใน permission_group_has_user_branchs
     * จึงต้องเติมแถวให้ทุกคู่ user/สาขา ที่มีสิทธิ์อยู่แล้วด้วย
     * สถานะเริ่มต้น = สถานะ "แก้ไขสัญญาเช่า" ของคนนั้น เพื่อให้ใครทำสัญญาได้/ไม่ได้เหมือนเดิมจนกว่าจะมาปรับเอง
     */
    public function up()
    {
        if (!DB::table('permissions')->where('id', Permission::CONTRACT_CREATE)->exists()) {
            DB::table('permissions')->insert([
                'id' => Permission::CONTRACT_CREATE,
                'name' => 'ทำสัญญาเช่า',
                'description' => 'สัญญาเช่า',
                'ref_permission_id' => 0,
                'ref_permission_group_id' => self::GROUP_CONTRACT,
            ]);
        }

        DB::insert(
            'INSERT INTO permission_group_has_user_branchs
                (ref_user_id, ref_branch_id, ref_permission_group_id, ref_permission_id, status, created_at, updated_at)
             SELECT ref_user_id, ref_branch_id, ?, ?,
                    COALESCE(MIN(CASE WHEN ref_permission_id = ? THEN status END), 1), NOW(), NOW()
             FROM permission_group_has_user_branchs
             GROUP BY ref_user_id, ref_branch_id
             HAVING SUM(ref_permission_id = ?) = 0',
            [self::GROUP_CONTRACT, Permission::CONTRACT_CREATE, Permission::CONTRACT_EDIT, Permission::CONTRACT_CREATE]
        );
    }

    public function down()
    {
        DB::table('permission_group_has_user_branchs')->where('ref_permission_id', Permission::CONTRACT_CREATE)->delete();
        DB::table('permissions')->where('id', Permission::CONTRACT_CREATE)->delete();
    }
};
