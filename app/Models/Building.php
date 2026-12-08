<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    // ลบตึก = soft delete (ดู Room) — ชื่อตึกต่อท้าย DELETED_SUFFIX ตอนลบ
    use SoftDeletes;

    const DELETED_SUFFIX = ' (ตึกถูกลบแล้ว)';

    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'buildings';

    public function floor()
    {
        return $this->hasMany('App\Models\Floor', 'ref_building_id', 'id');
    }
}
