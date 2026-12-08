<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'contracts';

    public function room()
    {
        // return $this->hasOne('App\Models\Room', 'occupancy_id', 'occupancy_id');
        return $this->hasOne('App\Models\Room', 'id', 'ref_room_id')->withTrashed(); // ห้องถูกลบแล้วยังแสดงประวัติ
    }
    public function room_by_occupancy_id()
    {
        // return $this->hasOne('App\Models\Room', 'occupancy_id', 'occupancy_id');
        return $this->hasOne('App\Models\Room', 'id', 'ref_room_id')->withTrashed(); // ห้องถูกลบแล้วยังแสดงประวัติ
    }
    public function renter()
    {
        return $this->hasOne('App\Models\Renter', 'id', 'ref_renter_id');
    }
    public function room_for_rent()
    {
        return $this->hasOne('App\Models\RoomForRent', 'id', 'ref_room_for_rent_id');
    }
}
