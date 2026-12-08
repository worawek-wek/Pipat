<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionGroupHasUserBranch extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'permission_group_has_user_branchs';

    /**
     * รายการ ref_permission_id ที่ "ถูกปิดสิทธิ์" (status = 0) ของผู้ใช้ในสาขาปัจจุบัน
     *
     * ความหมายเดิมของระบบคือ "บล็อกเมื่อมีแถวและ status = 0" เท่านั้น
     * ถ้ายังไม่มีแถวเลย = ยังไม่เคยกำหนดสิทธิ์ = ปล่อยผ่าน (ห้ามเปลี่ยนเป็นบล็อก ไม่งั้นคนที่ยังไม่มีแถวจะเข้าระบบไม่ได้)
     *
     * ตั้งใจไม่แคชในนี้: static cache จะค้างข้ามรีเควสต์เมื่อรันบน worker ที่ไม่ตายทุกรอบ
     * (และทำให้สิทธิ์ที่เพิ่งแก้ไม่มีผลจนกว่าจะรีสตาร์ท) การจำผลต่อ request อยู่ที่ Gate 'permission' ใน AuthServiceProvider
     *
     * โค้ดทั่วไปให้เช็คผ่าน Gate แทนการเรียกตัวนี้ตรง ๆ
     */
    public static function revoked_permission_ids($user_id = null, $branch_id = null)
    {
        $user_id = $user_id ?: auth()->id();
        $branch_id = $branch_id ?: session('branch_id');

        if (!$user_id || !$branch_id) {
            return [];
        }

        return static::where('ref_user_id', $user_id)
            ->where('ref_branch_id', $branch_id)
            ->where('status', 0)
            ->pluck('ref_permission_id')
            ->all();
    }

    /**
     * ตั้งสิทธิ์ของผู้ใช้ในสาขาเป็นค่าเริ่มต้นของตำแหน่ง (Permission::DEFAULT_REVOKED_BY_POSITION)
     * สร้างแถวที่ยังไม่มีให้ครบทุก permission แล้วเขียนสถานะทับทั้งหมด (สิทธิ์ที่เคยปรับเองจะถูกรีเซ็ต)
     * ต้องเรียกภายใน transaction ของผู้เรียก
     */
    public static function apply_position_default($user_id, $branch_id, $position_id)
    {
        $existing = static::where('ref_user_id', $user_id)
            ->where('ref_branch_id', $branch_id)
            ->pluck('ref_permission_id')
            ->all();

        foreach (Permission::whereNotIn('id', $existing)->get() as $permission) {
            $row = new static();
            $row->ref_user_id = $user_id;
            $row->ref_branch_id = $branch_id;
            $row->ref_permission_id = $permission->id;
            $row->ref_permission_group_id = $permission->ref_permission_group_id;
            $row->status = 1;
            $row->save();
        }

        $revoked = Permission::default_revoked_for_position($position_id);
        $rows = static::where('ref_user_id', $user_id)->where('ref_branch_id', $branch_id);

        (clone $rows)->update(['status' => 1]);
        if ($revoked) {
            (clone $rows)->whereIn('ref_permission_id', $revoked)->update(['status' => 0]);
        }
    }

    public function permission()
    {
        return $this->hasOne('App\Models\Permission', 'id', 'ref_permission_id');
    }
    public function permission_group()
    {
        return $this->hasOne('App\Models\PermissionGroup', 'id', 'ref_permission_group_id');
    }
}
