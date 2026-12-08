<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const GROUP_MENU = 1; // การเข้าถึง

    /**
     * เพิ่มสิทธิ์การเข้าถึงเมนู "บุคลากร" (/user)
     *
     * หน้า Permission ของบุคลากรแสดงเฉพาะสิทธิ์ที่มีแถวใน permission_group_has_user_branchs
     * จึงต้องเติมแถวให้ทุกคู่ user/สาขา ที่มีสิทธิ์อยู่แล้วด้วย
     * สถานะเริ่มต้น = เปิด เพราะเดิมเมนูนี้ทุกคนเห็น (ไม่เปลี่ยนพฤติกรรมจนกว่าจะมาปิดเอง)
     */
    public function up()
    {
        if (!DB::table('permissions')->where('id', Permission::MENU_USER)->exists()) {
            DB::table('permissions')->insert([
                'id' => Permission::MENU_USER,
                'name' => 'บุคลากร',
                'description' => 'การเข้าถึง',
                'ref_permission_id' => 0,
                'ref_permission_group_id' => self::GROUP_MENU,
                'created_at' => now(),
            ]);
        }

        DB::insert(
            'INSERT INTO permission_group_has_user_branchs
                (ref_user_id, ref_branch_id, ref_permission_group_id, ref_permission_id, status, created_at, updated_at)
             SELECT ref_user_id, ref_branch_id, ?, ?, 1, NOW(), NOW()
             FROM permission_group_has_user_branchs
             GROUP BY ref_user_id, ref_branch_id
             HAVING SUM(ref_permission_id = ?) = 0',
            [self::GROUP_MENU, Permission::MENU_USER, Permission::MENU_USER]
        );
    }

    public function down()
    {
        DB::table('permission_group_has_user_branchs')->where('ref_permission_id', Permission::MENU_USER)->delete();
        DB::table('permissions')->where('id', Permission::MENU_USER)->delete();
    }
};
