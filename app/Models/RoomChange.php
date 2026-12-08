<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ประวัติการย้ายห้อง (ดู database/sql/2026-11-10_create_room_changes.sql)
class RoomChange extends Model
{
    protected $table = 'room_changes';

    public function old_room()
    {
        return $this->belongsTo(Room::class, 'ref_old_room_id')->withTrashed();
    }
    public function new_room()
    {
        return $this->belongsTo(Room::class, 'ref_new_room_id')->withTrashed();
    }
    public function renter()
    {
        return $this->belongsTo(Renter::class, 'ref_renter_id');
    }
    public function invoice()
    {
        return $this->belongsTo(RentBill::class, 'ref_rent_bill_id');
    }
    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'ref_receipt_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'ref_user_id');
    }
}
