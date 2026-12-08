<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    // ลบห้อง = soft delete: ห้องหายจากทุกรายการ แต่บิล/ใบเสร็จ/สัญญา ฯลฯ ของห้องยังอยู่
    // (relation room() ของ model อื่นใส่ withTrashed() ไว้ ชื่อห้องต่อท้าย DELETED_SUFFIX ตอนลบ)
    use SoftDeletes;

    const DELETED_SUFFIX = ' (ห้องถูกลบแล้ว)';

    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'rooms';

    // ค่าปรับเริ่มต้น (ใช้ทั้งตอนสร้างห้องใหม่ และตอนห้องกลับมาว่าง):
    //   - วันนัดจ่าย (start_fine_day) = วันที่ 5 เสมอ (DEFAULT_START_FINE_DAY) — ไม่ใช้วันที่สิ้นสุดการชำระของสาขา
    //   - ค่าปรับรายวัน / ค่าปรับสูงสุด = ลอกจากห้องล่าสุดในสาขาที่ตั้งค่าปรับไว้แล้ว
    //     ถ้าสาขายังไม่มีห้องไหนตั้งค่าปรับ → ใช้ค่าตั้งต้น 50 บาท/วัน สูงสุด 3,000
    const DEFAULT_FINE_DAY = 50;
    const DEFAULT_MAXIMUM_FINE = 3000;
    const DEFAULT_START_FINE_DAY = 5;

    // $exceptRoomId = ไม่ลอกจากห้องนี้ (ตอนรีเซ็ตห้องที่ว่าง กันลอกค่าที่ตั้งเองของห้องตัวเองกลับมา)
    public static function defaultFine($branch_id, $exceptRoomId = null): array
    {
        $source = static::whereHas('floor.building', function ($query) use ($branch_id) {
                            $query->where('ref_branch_id', $branch_id);
                        })
                        ->where('fine_day', '>', 0)
                        ->when($exceptRoomId, fn ($q) => $q->where('id', '!=', $exceptRoomId))
                        ->orderBy('id', 'desc')
                        ->first();

        return [
            'fine_type'      => 1,
            'fine_day'       => $source ? (int) $source->fine_day : self::DEFAULT_FINE_DAY,
            'maximum_fine'   => $source ? (int) $source->maximum_fine : self::DEFAULT_MAXIMUM_FINE,
            'start_fine_day' => self::DEFAULT_START_FINE_DAY,
        ];
    }

    // ห้องกลับมาว่าง (ย้ายออก / ผู้เช่าหนี / ย้ายห้อง / ยกเลิกการจอง) → ค่าปรับกลับเป็นค่าเริ่มต้นของสาขา
    public function resetFineToDefault(): void
    {
        $branch_id = $this->floor?->building?->ref_branch_id;
        if (!$branch_id) {
            return;
        }
        $this->forceFill(static::defaultFine($branch_id, $this->id))->save();
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class, 'ref_floor_id')->withTrashed(); // ชั้นถูกลบแล้วยังแสดงประวัติ
    }
    public function rent_bill()
    {
        return $this->hasMany('App\Models\RentBill', 'ref_room_id', 'id');
    }
    public function rent_bill_booking()
    {
        return $this->hasOne('App\Models\RentBill', 'ref_room_id', 'id')->where('ref_type_id', 3);
    }
    public function rent_bill_deposit()
    {
        return $this->hasOne('App\Models\RentBill', 'ref_room_id', 'id')->where('ref_type_id', 2);
    }
    public function rent_bill_rent()
    {
        return $this->hasOne('App\Models\RentBill', 'ref_room_id', 'id')->where('ref_type_id', 1);
    }
    public function rent_bill_247() // บิลค้างชำระ
    {
        return $this->hasMany('App\Models\RentBill', 'ref_room_id', 'id')->whereIn('ref_status_id', [2,4,7]);
    }
    public function rent_bill_overdue() // บิลค้างชำระ
    {
        return $this->hasMany('App\Models\RentBill', 'ref_room_id', 'id')->whereIn('ref_status_id', [2,4,7]);
    }
    public function room_status()
    {
        return $this->hasOne('App\Models\StatusRoom', 'id', 'status');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'ref_user_id');
    }
    public function contract()
    {
        return $this->hasOne(Contract::class, 'ref_room_id', 'id')
                    ->whereRaw('contracts.occupancy_id = ?', [$this->occupancy_id]);
    }
    public function room_for_rent_main()
    {
        return $this->hasOne(RoomForRents::class, 'ref_room_id', 'id')
                    ->where('status', 1)
                    ->where('is_advance_booking', 0) // กัน booking จองล่วงหน้าหลุดมาเป็นผู้เช่าปัจจุบัน
                    ->latest('id');
    }
    public function room_for_rent() // สำหรับ ผู้เช่า ปัจจุบัน
    {
        return $this->hasOne('App\Models\RoomForRents', 'occupancy_id', 'occupancy_id');
    }
    public function advance_booking() // ผู้จองล่วงหน้า (ยังมีผู้เช่าเดิมอยู่) - ปัจจุบันซ้อนได้ชั้นเดียว ใช้ FIFO เผื่ออนาคต
    {
        return $this->hasOne('App\Models\RoomForRents', 'ref_room_id', 'id')
                    ->where('is_advance_booking', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'asc');
    }
    public function room_for_rent_all() // สำหรับ ผู้เช่า ปัจจุบัน
    {
        return $this->hasMany('App\Models\RoomForRents', 'occupancy_id', 'occupancy_id');
    }
    public function room_for_rent_s()
    {
        return $this->hasMany('App\Models\RoomForRents', 'ref_room_id', 'id');
    }
    // public function room_has_asset()
    // {
    //     return $this->hasOne('App\Models\RoomForRents', 'ref_room_id', 'id')->where('status', 0);
    // }
    public function room_has_service()
    {
        return $this->hasMany('App\Models\RoomHasService', 'ref_room_id', 'id');
    }
    public function room_has_discount()
    {
        return $this->hasMany('App\Models\RoomHasDiscount', 'ref_room_id', 'id');
    }
    public function last_meter()
    {
        return $this->hasOne('App\Models\Meter', 'ref_room_id', 'id')->orderBy('year', 'desc')->orderBy('month', 'desc');
    }
    public function meterCurrent()
    {
        return $this->hasOne(Meter::class, 'ref_room_id');
    }

    public function meterPrevious()
    {
        return $this->hasOne(Meter::class, 'ref_room_id');
    }
}
