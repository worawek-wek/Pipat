<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalcontractModel extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'tb_rentalcontract';
    protected $fillable = [
        'ref_branch_id', 'detail', 'margin_top', 'margin_right', 'margin_bottom', 'margin_left', 'status'
    ];

    // สัญญาเช่าของสาขา — สาขาที่ยังไม่เคยตั้งค่าได้ model ว่าง (ยังไม่บันทึก) กลับไป
    public static function forBranch($branch_id)
    {
        return static::firstOrNew(['ref_branch_id' => $branch_id]);
    }

    // สัญญาเช่าตามสาขาของห้อง (ใช้ตอนพิมพ์สัญญา — ยึดสาขาของห้อง ไม่ใช่สาขาที่เลือกอยู่)
    public static function forRoom($room_id)
    {
        $branch_id = Room::with('floor.building')->find($room_id)?->floor?->building?->ref_branch_id;

        return static::forBranch($branch_id ?? session('branch_id'));
    }
}
