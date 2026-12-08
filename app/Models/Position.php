<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    // use HasFactory;
    protected $fillable = [
        'position_name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'positions';

    // id ของแถวในตาราง positions
    const OWNER    = 1; // เจ้าของหอพัก
    const EMPLOYEE = 2; // พนักงาน
    const MAID     = 3; // แม่บ้าน
    const SECURITY = 4; // รปภ
}
