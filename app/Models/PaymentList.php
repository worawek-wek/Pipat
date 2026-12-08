<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentList extends Model
{
    // use HasFactory;
    protected $fillable = [
        'title',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'payment_lists';

    const DEPOSIT_TITLE = 'เงินประกันห้อง';

    /**
     * รายการอื่นในบิลค่าประกัน (ทุกรายการที่ไม่ใช่ "เงินประกันห้อง" เช่น ค่าคีย์การ์ด, คีย์การ์ด1ชิ้น)
     * เป็นค่าใช้จ่าย ไม่ใช่เงินประกัน: นับในยอดค้าง/หน้าชำระเงิน แต่ไม่แสดงเป็นยอดเงินประกัน และไม่คืนตอนย้ายออก
     * ใช้กับรายการที่ไม่ใช่ส่วนลด (discount = 0) เท่านั้น
     */
    public static function isDepositExtra($title)
    {
        return trim((string) $title) !== self::DEPOSIT_TITLE;
    }

    public function room_for_rent()
    {
        return $this->hasOne('App\Models\RoomForRents', 'id', 'ref_room_for_rent_id');
    }
    public function invoice()
    {
        return $this->hasOne('App\Models\RentBill', 'id', 'ref_payment_id')->where('document_type', 1);
    }
    public function receipt()
    {
        return $this->hasOne('App\Models\Receipt', 'id', 'ref_payment_id')->where('document_type', 2);
    }
}
