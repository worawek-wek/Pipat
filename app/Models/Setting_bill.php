<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting_bill extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'setting_bill';
    public $timestamps = true;
    protected $fillable = [
        'ref_branch_id', 'type', 'company_name', 'address', 'tax_no',
        'phone', 'email', 'type_doc', 'detail_footer', 'detail_doc'
    ];

    // หัวบิลของสาขา — สาขาที่ยังไม่เคยตั้งค่าได้ model ว่าง (ยังไม่บันทึก) กลับไป
    public static function forBranch($branch_id)
    {
        return static::firstOrNew(['ref_branch_id' => $branch_id]);
    }

    // หัวบิลตามสาขาของห้อง (ใช้ตอนพิมพ์เอกสาร — ยึดสาขาของเอกสาร ไม่ใช่สาขาที่เลือกอยู่)
    public static function forRoom($room_id)
    {
        $branch_id = Room::with('floor.building')->find($room_id)?->floor?->building?->ref_branch_id;

        return static::forBranch($branch_id ?? session('branch_id'));
    }

}
