<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    // use HasFactory;
    protected $fillable = [
        'receipt_number',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'receipts';
    
    public function renter()
    {
        return $this->hasOne('App\Models\Renter', 'id', 'ref_renter_id');
    }
    public function status()
    {
        return $this->hasOne('App\Models\StatusRentBill', 'id', 'ref_status_id');
    }
    public function bank()
    {
        return $this->hasOne('App\Models\Bank', 'id', 'ref_bank_id');
    }

    /**
     * รายละเอียดการชำระเงิน (เมนูบัญชี > ใบเสร็จรับเงิน: ตาราง + Excel ใช้ร่วมกัน)
     * คืน ['channel' => 'โอนเงิน', 'split' => bool, 'date' => 'ชำระ 20/11/2026 09:47 น.', 'bank' => 'ธนาคาร... 123'] ช่องไหนไม่มี = null
     */
    public function paymentDetail(): array
    {
        $channel = [1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'][$this->payment_channel] ?? null;
        $date = null;
        if ($this->payment_date) {
            $date = 'ชำระ ' . date('d/m/Y', strtotime($this->payment_date));
            if ($this->payment_channel == 2 && $this->transfer_time) {
                $date .= ' ' . substr($this->transfer_time, 0, 5) . ' น.';
            }
        }
        $bank = ($this->payment_channel == 2 && $this->bank)
            ? trim($this->bank->bank . ' ' . $this->bank->bank_account_number)
            : null;

        return [
            'channel' => $channel,
            'split'   => $this->payment_format == 2,
            'date'    => $date,
            'bank'    => $bank,
        ];
    }
    public function invoice()
    {
        return $this->hasOne('App\Models\RentBill', 'id', 'ref_rent_bill_id');
    }

    /**
     * ประเภทการชำระสำหรับแดชบอร์ด: 1 = ตรงเวลา, 2 = ล่าช้าแบบนัดเวลา, 3 = ล่าช้าแบบไม่ได้นัดเวลา
     * ตรงเวลา/ล่าช้า ยึด payment_on_time ที่บันทึกตอนรับชำระ (1 = ตรงเวลา)
     * ล่าช้า → แยกตามค่าปรับที่ตั้งในบิล (ไม่ใช่ค่าที่บันทึกไว้ในใบเสร็จ):
     *   บิลมีการตั้งค่าค่าปรับ (fine_per_day > 0) และวันที่ชำระไม่เลยวันนัดจ่ายของบิล (fine_start_date) → 2
     *   นอกนั้น (บิลไม่มีค่าปรับ / ชำระเลยวันนัดจ่าย) → 3
     * ต้องโหลด relation invoice มาก่อน (with('invoice')) กัน query ทีละใบ
     */
    public function paymentTimingType(): int
    {
        if ((int) $this->payment_on_time === 1) {
            return 1;
        }
        $bill = $this->invoice;
        $paid = $this->payment_date ?: $this->created_at;
        if ($bill && $bill->fine_per_day > 0 && !empty($bill->fine_start_date) && $paid
            && date('Y-m-d', strtotime($paid)) <= date('Y-m-d', strtotime($bill->fine_start_date))) {
            return 2;
        }
        return 3;
    }
    public function receipt_rent_bill_move_out() // บิลย้ายออก
    {
        return $this->hasMany(Receipt::class, 'ref_contract_id', 'ref_contract_id')->where('ref_type_id', 1)->where('paid_on_checkout', 1)->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
    }
    public function receipt_rent_bill_move_out_deduct_deposit() // บิลย้ายออก
    {
        return $this->hasMany(Receipt::class, 'ref_contract_id', 'ref_contract_id')->where('ref_type_id', 1)->where('payment_channel', 3)->where('paid_on_checkout', 1)->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
    }
    public function receipt_move_out() // บิลย้ายออก
    {
        return $this->hasOne(Receipt::class, 'ref_contract_id', 'ref_contract_id')->where('ref_type_id', 4)->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
    }
    public function receipt_bad_debt() // บิลหนี้สูญ
    {
        return $this->hasOne(Receipt::class, 'ref_contract_id', 'ref_contract_id')->where('ref_type_id', 5)->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
    }
    public function deposit_move_out() // บิลคืนเงินประกิน
    {
        return $this->hasOne(Receipt::class, 'ref_contract_id', 'ref_contract_id')->where('ref_type_id', 6)->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
    }
    public function room()
    {
        return $this->hasOne('App\Models\Room', 'id', 'ref_room_id')->withTrashed(); // ห้องถูกลบแล้วยังแสดงประวัติ
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'ref_user_id');
    }
    public function payment_list()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('document_type', 2);
    }
    public function payment_list_fine()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('fine', 1)->where('document_type', 2); // จริง ๆ ต้อง fine = 1
    }
    public function payment_list_not_fine()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('fine', 0)->where('document_type', 2);
    }
    public function payment_parking_fee_array()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('paid', 0)
                    ->where('title', 'like', '%ค่าที่จอดรถยนต์%');
    }
    public function payment_rent_room()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('paid', 0)
                    ->where('title', 'like', '%ค่าเช่าห้อง (Room rate)%');
    }
    public function payment_car_parking_fee()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('title', 'like', '%ค่าที่จอดรถยนต์%');
    }
    public function payment_motorcycle_parking_fee()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('title', 'like', '%ค่าที่จอดมอเตอร์ไซค์%');
    }
    public function payment_water()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('title', 'like', '%ค่าน้ำ%');
    }

    public function payment_electricity()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('title', 'like', '%ค่าไฟฟ้า%');
    }
    public function payment_other_array()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 2)
                    ->where('paid', 0)
                    ->where(function ($query) {
                        $query->where('title', 'NOT LIKE', '%ค่าเช่าห้อง (Room rate)%')
                                ->where('title', 'NOT LIKE', '%ค่าน้ำ%')
                                ->where('title', 'NOT LIKE', '%ค่าไฟฟ้า%')
                                ->where('title', 'NOT LIKE', '%ค่าที่จอดรถยนต์%');
                    });
    }
    public function getPaymentOtherTotalAmountAttribute()
    {
        $lists = $this->payment_other_array; // relation ที่คุณมีอยู่แล้ว

        if ($lists->isEmpty()) {
            return 0;
        }

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return $total - $discount;
    }
    public function getTotalAmountAttribute()
    {

        $lists = $this->payment_list; // ใช้ attribute ที่ถูกโหลดแล้ว

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return $total - $discount;
    }
    /**
     * ยอดเงินที่เข้าบัญชีจริงของใบเสร็จใบนี้ (บวก = เงินเข้า, ลบ = เงินออก) ใช้กับ รอคอนเฟิร์ม / ยอดในบัญชี
     * ใบย้ายออก (ref_type_id 7) ย้ายออกปกติ: total_amount เป็นบวกเมื่อคืนเงินประกัน (เงินออก) และลบเมื่อเก็บเงินเพิ่ม (เงินเข้า) จึงกลับเครื่องหมาย
     * ใบย้ายออก ของผู้เช่าหนี (move_out_type 2): ไม่มีเงินเข้า-ออกจริง (ยอดไม่เพิ่มไม่ลด) → 0 ไม่นับใน รอคอนเฟิร์ม / ยอดในบัญชี
     */
    public function getCashInAmountAttribute()
    {
        if ($this->isBadDebtMoveOut()) {
            return 0;
        }
        if ($this->ref_type_id == 7) {
            return -$this->total_amount;
        }
        return $this->total_amount;
    }
    /** ใบย้ายออก ของผู้เช่าหนี — ไม่ลงรายรับ-รายจ่าย ไม่เข้ารอคอนเฟิร์ม ไม่นับยอดในบัญชี */
    public function isBadDebtMoveOut(): bool
    {
        return $this->ref_type_id == 7 && $this->move_out_type == 2;
    }
    public function getTotalFineAmountAttribute()
    {
        $lists = $this->payment_list_fine; // ใช้ความสัมพันธ์ fine=1

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return $total - $discount;
    }
    public function getTotalNotFineAmountAttribute()
    {
        $lists = $this->payment_list_not_fine;

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return $total - $discount;
    }
    public function getTotalNotDiscountAmountAttribute()
    {
        return $this->payment_list->where('discount', 0)->sum('price');
    }
}
