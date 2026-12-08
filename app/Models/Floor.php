<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Floor extends Model
{
    // ลบชั้น = soft delete (ดู Room) — ชื่อชั้นต่อท้าย DELETED_SUFFIX ตอนลบ
    use SoftDeletes;

    const DELETED_SUFFIX = ' (ชั้นถูกลบแล้ว)';

    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'floors';

    public function building()
    {
        return $this->belongsTo(Building::class, 'ref_building_id')->withTrashed(); // ตึกถูกลบแล้วยังแสดงประวัติ
    }
    public function room()
    {
        return $this->hasMany('App\Models\Room', 'ref_floor_id', 'id')->orderBy('rooms.name');
    }
}
