<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const GROUP_DEPOSIT = 5;

    /**
     * เพิ่มสิทธิ์ "ชำระเงิน" ของใบเสร็จรับเงินค่าประกันห้อง แยกออกจาก "แก้ไขบิล" (เดิมปุ่มชำระใช้สิทธิ์แก้ไขบิล)
     *
     * หน้า Permission ของบุคลากรแสดงเฉพาะสิทธิ์ที่มีแถวใน permission_group_has_user_branchs
     * จึงต้องเติมแถวให้ทุกคู่ user/สาขา ที่มีสิทธิ์อยู่แล้วด้วย
     * สถานะเริ่มต้น = สถานะ "แก้ไขบิล" ค่าประกันของคนนั้น เพื่อให้ใครชำระได้/ไม่ได้เหมือนเดิมจนกว่าจะมาปรับเอง
     */
    public function up()
    {
        if (!DB::table('permissions')->where('id', Permission::DEPOSIT_PAYMENT)->exists()) {
            DB::table('permissions')->insert([
                'id' => Permission::DEPOSIT_PAYMENT,
                'name' => 'ชำระเงิน',
                'description' => 'ใบเสร็จรับเงินค่าประกันห้อง',
                'ref_permission_id' => 0,
                'ref_permission_group_id' => self::GROUP_DEPOSIT,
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
            [self::GROUP_DEPOSIT, Permission::DEPOSIT_PAYMENT, Permission::DEPOSIT_EDIT, Permission::DEPOSIT_PAYMENT]
        );
    }

    public function down()
    {
        DB::table('permission_group_has_user_branchs')->where('ref_permission_id', Permission::DEPOSIT_PAYMENT)->delete();
        DB::table('permissions')->where('id', Permission::DEPOSIT_PAYMENT)->delete();
    }
};
