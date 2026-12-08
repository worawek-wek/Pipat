<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentBill extends Model
{
    // use HasFactory;
    protected $fillable = [
        'invoice_number',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'rent_bills';

    /**
     * หา sequence ล่าสุด (6 หลักท้าย) ของเลข invoice ตาม prefix เช่น "INV202606"
     * scope ด้วย prefix ของเลข invoice ตรงๆ ไม่ใช้คอลัมน์ month/year
     * (กันเลขซ้ำ: เดิม query ด้วย month แต่บิลบันทึกคนละ month กับ prefix → มองไม่เห็นบิลใหม่ เลขเลยซ้ำ)
     * คืนค่า sequence ล่าสุด (ผู้เรียก +1 เอง) — 0 ถ้ายังไม่มี
     */
    public static function maxInvoiceSequence(string $prefix): int
    {
        $latest = static::where('invoice_number', 'like', $prefix . '%')
                        ->lockForUpdate()
                        ->orderByRaw('CAST(SUBSTRING(invoice_number, -6) AS UNSIGNED) DESC')
                        ->first();

        return $latest ? (int) substr($latest->invoice_number, -6) : 0;
    }

    /**
     * จำการคิดค่าปรับไว้กับบิล — เรียกตอนกดคอนเฟิร์มบิลเท่านั้น (ยังไม่ save ผู้เรียก save เอง)
     * วันเริ่มปรับ = วันที่ start_fine_day ของ "เดือนถัดจากเดือนบิล" ไม่ขึ้นกับว่ากดคอนเฟิร์มเดือนไหน
     *   เช่น บิลเดือน 10 ตั้งวันที่ 20 → fine_start_date = 20/11 → ค่าปรับเริ่มนับวันที่ 21/11
     *   วันที่เกินจำนวนวันของเดือน (เช่น 31 ในเดือน 11) → ใช้วันสุดท้ายของเดือน
     * ห้องไม่ได้ตั้งค่าปรับ → fine_per_day = 0 (จำว่าบิลนี้ไม่มีค่าปรับ)
     */
    public function lockFineFromRoom(): void
    {
        $room       = $this->room;
        $fineDay    = (int) @$room->fine_day;
        $startDay   = (int) @$room->start_fine_day;
        $billMonth  = sprintf('%04d-%02d-01', $this->year, $this->month);
        $dueMonth   = date('Y-m-01', strtotime($billMonth.' +1 month'));

        $this->fine_start_date = $startDay > 0
            ? date('Y-m-', strtotime($dueMonth)).str_pad(min($startDay, (int) date('t', strtotime($dueMonth))), 2, '0', STR_PAD_LEFT)
            : null;
        $this->fine_per_day = ($fineDay > 0 && $startDay > 0) ? $fineDay : 0;
        // เพดานค่าปรับ: ไม่กำหนด (0) → จำนวนวันของเดือนบิล × ค่าปรับรายวัน (ตามหน้าตั้งค่าค่าปรับ)
        $this->fine_max = (int) @$room->maximum_fine > 0
            ? (int) $room->maximum_fine
            : (int) date('t', strtotime($billMonth)) * $fineDay;
    }

    // ล้างการจำค่าปรับ (ยกเลิกใบแจ้งหนี้กลับเป็นไม่สมบูรณ์) → คอนเฟิร์มใหม่จะจำใหม่ตามตั้งค่าตอนนั้น
    public const CLEAR_FINE_LOCK = ['fine_start_date' => null, 'fine_per_day' => null, 'fine_max' => null];

    /**
     * บิลค่าเช่าเดือน $year/$month เป็น "บิลค่าเช่าเดือนแรก" ของสัญญานี้หรือไม่
     * = เป็นเดือนที่ทำสัญญา หรือเดือนถัดไป (เข้าพักหลังวันทำบิล บิลแรกจะเป็นเดือนถัดไป)
     *   และยังไม่มีบิลค่าเช่า (ไม่นับที่ยกเลิก) ของสัญญาเดียวกันในเดือนก่อนหน้า
     * จำกัดช่วงเดือน กันผู้เช่าเก่าที่บิลใบแรกในระบบเป็นบิลนำเข้า (ไม่ใช่เดือนแรกเข้าจริง)
     * บิลเดือนแรกต้องใช้เลขมิเตอร์แรกเข้าในสัญญาเป็นเลขตั้งต้นเสมอ
     *
     * ย้ายห้อง = เหมือนเข้าพักใหม่: ถ้าสัญญานี้ย้ายเข้าห้องปัจจุบันมาจากการย้ายห้อง (room_changes)
     * นับเดือนแรกจากวันที่ย้ายห้อง และดูเฉพาะบิลของห้องปัจจุบัน (บิลเก่าอยู่ห้องเดิม)
     * — เลขมิเตอร์เข้าพักในสัญญาถูกแทนด้วยเลขที่กรอกตอนย้ายห้องแล้ว (RoomController::change_room_submit)
     */
    public static function isFirstRentBillOfContract($contract, $year, $month): bool
    {
        if (!$contract || !$contract->contract_date) {
            return false;
        }
        $startDate = $contract->contract_date;
        $roomId    = null;
        $roomChange = RoomChange::where('occupancy_id', $contract->occupancy_id)
                                ->where('ref_new_room_id', $contract->ref_room_id)
                                ->where('occupancy_id', '!=', 0)
                                ->latest('id')
                                ->first();
        if ($roomChange) {
            $startDate = $roomChange->change_date;
            $roomId    = $contract->ref_room_id;
        }

        $contractStart = \Carbon\Carbon::parse($startDate)->startOfMonth();
        $billMonth     = \Carbon\Carbon::create((int) $year, (int) $month, 1);
        if ($billMonth->lt($contractStart) || $billMonth->gt($contractStart->copy()->addMonth())) {
            return false;
        }
        return !static::where('ref_contract_id', $contract->id)
                       ->where('ref_type_id', 1) // 1 = ค่าเช่าห้อง
                       ->where('ref_status_id', '!=', 6) // ไม่นับที่ยกเลิก
                       ->when($roomId, fn ($q) => $q->where('ref_room_id', $roomId))
                       ->whereRaw('(year * 100 + month) < ?', [(int) $year * 100 + (int) $month])
                       ->exists();
    }

    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'ref_user_id');
    }
    public function contract()
    {
        return $this->hasOne('App\Models\Contract', 'id', 'ref_contract_id');
    }
    public function room()
    {
        return $this->hasOne('App\Models\Room', 'id', 'ref_room_id')->withTrashed(); // ห้องถูกลบแล้วยังแสดงประวัติ
    }
    public function room_for_rent()
    {
        return $this->hasOne('App\Models\RoomForRents', 'id', 'ref_room_for_rent_id');
    }
    public function additional_costs()
    {
        return $this->hasMany('App\Models\AdditionalCosts', 'ref_rent_bill_id', 'id');
    }
    public function receipt()
    {
        return $this->hasMany(Receipt::class, 'ref_rent_bill_id', 'id');
    }
    public function receipt_move_out()
    {
        return $this->hasOne(Receipt::class, 'ref_rent_bill_id', 'id');
    }
    public function receipt_pay_cash()
    {
        return $this->hasMany(Receipt::class, 'ref_rent_bill_id', 'id')->where('payment_channel',1)->where('ref_status_id', '!=', 6);
    }
    public function receipt_pay_transfer()
    {
        return $this->hasMany(Receipt::class, 'ref_rent_bill_id', 'id')->where('payment_channel',2)->where('ref_status_id', '!=', 6);
    }
    public function getTotalPaidIncludingFineAttribute()  // total_paid_including_fine
    {
        return $this->receipt->where('ref_status_id', '!=', 6)->sum(function ($receipt) {
            $total = $receipt->payment_list->where('discount', 0)->sum('price');
            $discount = $receipt->payment_list->where('discount', 1)->sum('price');
            return $total - $discount;
        });
    }
    public function getTotalPaidCashAttribute()  // total_paid_cash
    {
        return $this->receipt_pay_cash->sum(function ($receipt_pay_cash) {
            $total = $receipt_pay_cash->payment_list->where('discount', 0)->sum('price');
            $discount = $receipt_pay_cash->payment_list->where('discount', 1)->sum('price');
            return $total - $discount;
        });
    }
    public function getTotalPaidTransferAttribute()  // total_paid_cash
    {
        return $this->receipt_pay_transfer->sum(function ($receipt_pay_transfer) {
            $total = $receipt_pay_transfer->payment_list->where('discount', 0)->sum('price');
            $discount = $receipt_pay_transfer->payment_list->where('discount', 1)->sum('price');
            return $total - $discount;
        });
    }
    public function getTotalPaidAmountAttribute()
    {
        return $this->receipt->where('ref_status_id', '!=', 6)->sum(function ($receipt) {
            $total = $receipt->payment_list_not_fine->where('discount', 0)->sum('price');
            $discount = $receipt->payment_list_not_fine->where('discount', 1)->sum('price');
            return $total - $discount;
        });
    }
    public function getTotalNotDiscountAmountAttribute()
    {
        return $this->receipt->where('ref_status_id', '!=', 6)->sum(function ($receipt) {
            return $receipt->payment_list->where('discount', 0)->sum('price');
        });
    }
    public function status()
    {
        return $this->hasOne('App\Models\StatusRentBill', 'id', 'ref_status_id');
    }
    public function payment_list()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('document_type', 1);
    }
    // public function payment_list_installment()
    // {
    //     return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('document_type', 1)->where('installment_payment', 1);
    // }
    public function payment_list_not_paid() // รายการที่ยังไม่ชำระ
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')->where('document_type', 1)->where('paid', 0);
    }
    public function payment_not_discount()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('discount', 0);
    }
    public function payment_discount_array() // สำหรับชำระเงิน ดึงแค่ List ที่ยังไม่ชำระ
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('discount', 1)
                    ->where('paid', 0);
    }
    public function payment_other_array() // สำหรับชำระเงิน ดึงแค่ List ที่ยังไม่ชำระ
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where(function ($query) {
                        $query->where('title', 'NOT LIKE', '%ค่าเช่าห้อง (Room rate)%')
                                // ค่าเช่าเฟอร์นิเจอร์/แอร์ อยู่กลุ่ม "ค่าเช่าห้อง" (payment_rent_room_array)
                                ->whereNotIn('title', [\App\Services\RoomRentLines::FURNITURE, \App\Services\RoomRentLines::AIR])
                                ->where('title', 'NOT LIKE', '%ค่าน้ำ (Water rate)%')
                                ->where('title', 'NOT LIKE', '%ค่าไฟฟ้า (Electrical rate)%')
                                ->where('title', 'NOT LIKE', '%ค่าที่จอด%');
                    });
    }
    public function payment_fine() // สำหรับชำระเงิน ดึงแค่ List ค่าปรับ เกินชำระ
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where('title', 'like', '%ค่าปรับ เกินชำระ%');
    }
    public function payment_rent_room_array() // สำหรับชำระเงิน ดึงแค่ List ที่ยังไม่ชำระ (ค่าเช่าห้อง + ค่าเช่าเฟอร์นิเจอร์/แอร์)
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where(function ($query) {
                        $query->where('title', 'like', '%ค่าเช่าห้อง (Room rate)%')
                              ->orWhereIn('title', [\App\Services\RoomRentLines::FURNITURE, \App\Services\RoomRentLines::AIR]);
                    });
    }
    public function payment_meter_array() // สำหรับชำระเงิน ดึงแค่ List ที่ยังไม่ชำระ
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where(function ($query) {
                        $query->where('title', 'like', '%ค่าน้ำ (Water rate)%')
                            ->orWhere('title', 'like', '%ค่าไฟฟ้า (Electrical rate)%');
                    });
    }
    public function payment_parking_fee_array() // สำหรับชำระเงิน ดึงแค่ List ที่ยังไม่ชำระ
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where('title', 'like', '%ค่าที่จอด%'); // ครอบคลุมทั้งรถยนต์/มอเตอร์ไซค์ ให้ตรงกับที่ payment_other_array ตัดออก
    }
    public function payment_rent_room()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('paid', 0)
                    ->where('title', 'like', '%ค่าเช่าห้อง (Room rate)%');
    }
    public function payment_car_parking_fee()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('title', 'like', '%ค่าที่จอดรถยนต์%');
    }
    public function payment_motorcycle_parking_fee()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('title', 'like', '%ค่าที่จอดมอเตอร์ไซค์%');
    }
    public function payment_water()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('title', 'like', '%ค่าน้ำ (Water rate)%');
    }

    public function payment_electricity()
    {
        return $this->hasOne('App\Models\PaymentList', 'ref_payment_id', 'id')
                    ->where('document_type', 1)
                    ->where('title', 'like', '%ค่าไฟฟ้า (Electrical rate)%');
    }
    public function getTotalAmountAttribute()
    {

        $lists = $this->payment_list; // ใช้ attribute ที่ถูกโหลดแล้ว

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');


        return $total - $discount;
    }
    // public function getTotalInstallmentPaymentPriceAttribute()
    // {

    //     $lists = $this->payment_list; // ใช้ attribute ที่ถูกโหลดแล้ว

    //     $total = $lists->where('discount', 0)->sum('price');
    //     $discount = $lists->where('discount', 1)->sum('price');


    //     return $total - $discount;
    // }
    public function getNotDiscountAttribute()
    {

        $lists = $this->payment_list; // ใช้ attribute ที่ถูกโหลดแล้ว

        return $lists->where('discount', 0)->sum('price');
    }
    public function getBalanceAmountAttribute()
    {
        // ดึงยอดรวมที่ต้องจ่ายจาก payment_list ของ RentBill (document_type = 1)
        $this->loadMissing('payment_list', 'receipt.payment_list');

        $billAmount = $this->payment_list->where('discount', 0)->sum('price')
                    - $this->payment_list->where('discount', 1)->sum('price');

        // รวมยอดที่จ่ายแล้วใน receipt (ไม่นับใบเสร็จที่ถูกยกเลิก status 6)
        $paidAmount = $this->receipt->where('ref_status_id', '!=', 6)->sum(function ($receipt) {
            return $receipt->total_amount; // ต้องมี accessor นี้ใน Receipt
        });

        return $billAmount - $paidAmount;
    }

    /**
     * บิลค่าประกัน (แบ่งจ่าย): ยอดของแต่ละรายการในบิล ว่าชำระไปแล้วเท่าไหร่ / เหลือเท่าไหร่
     * - จับคู่รายการในใบเสร็จกับรายการในบิลด้วยชื่อ (title) — ใบเสร็จเก่าที่ชื่อ "ค่าเงินประกันห้อง" นับเป็น "เงินประกันห้อง"
     * - ยอด "หักจากค่าจองห้องพัก" (ส่วนลดในบิล) นับเป็นยอดที่ชำระแล้ว เริ่มหักจากรายการแรก
     *   (ถ้าใบเสร็จเก่ามีบรรทัดหักค่าจองอยู่แล้ว = หักไปแล้ว ไม่หักซ้ำ)
     * - ไม่นับใบเสร็จที่ยกเลิก (status 6)
     * คืนค่า array ของ ['id','title','price','paid','remaining'] เรียงตามรายการในบิล
     */
    public function depositItemBreakdown()
    {
        $this->loadMissing('payment_list', 'receipt.payment_list');
        $bookingTitle = 'หักจากค่าจองห้องพัก';

        $bookingDeduct = (float) $this->payment_list->where('discount', 1)->where('title', $bookingTitle)->sum('price');

        $paidByTitle = [];
        foreach ($this->receipt->where('ref_status_id', '!=', 6) as $rc) {
            foreach ($rc->payment_list as $pl) {
                $title = trim((string) $pl->title);
                if ($pl->discount == 1) {
                    if ($title === $bookingTitle) $bookingDeduct -= (float) $pl->price; // หักค่าจองในใบเสร็จไปแล้ว
                    continue;
                }
                if ($title === 'ค่าเงินประกันห้อง') $title = PaymentList::DEPOSIT_TITLE;
                $paidByTitle[$title] = ($paidByTitle[$title] ?? 0) + (float) $pl->price;
            }
        }
        $bookingDeduct = max(0, $bookingDeduct);

        $items = [];
        foreach ($this->payment_list->where('discount', 0) as $bl) {
            $title = trim((string) $bl->title);
            $price = (float) $bl->price;

            $fromBooking = min($bookingDeduct, $price);
            $bookingDeduct -= $fromBooking;

            $fromReceipt = min($paidByTitle[$title] ?? 0, $price - $fromBooking);
            if (isset($paidByTitle[$title])) $paidByTitle[$title] -= $fromReceipt; // ชื่อซ้ำหลายแถว: ใช้ยอดที่เหลือกับแถวถัดไป

            $paid = $fromBooking + $fromReceipt;
            $items[] = [
                'id'           => $bl->id,
                'title'        => $bl->title,
                'price'        => $price,
                'paid'         => $paid,
                'from_booking' => $fromBooking, // ส่วนที่หักจากค่าจอง (ไม่ได้มาจากใบเสร็จ)
                'remaining'    => max(0, $price - $paid),
            ];
        }

        // เฉพาะใบเสร็จเก่าแบบก้อนเดียว ("ค่าเงินประกันห้อง") ที่จ่ายเกินยอดเงินประกันเพราะรวมค่าคีย์การ์ดไปด้วย → ส่วนเกินหักรายการที่ยังค้างตามลำดับ
        // รายการอื่น/แถวที่ "เพิ่มรายการ" ตอนชำระ (แม้ชื่อตรงกับรายการในบิล) ส่วนที่เกินเป็นค่าใช้จ่ายเพิ่ม ห้ามนำไปหักเงินประกัน
        $leftover = $paidByTitle[PaymentList::DEPOSIT_TITLE] ?? 0;
        foreach ($items as &$it) {
            if ($leftover <= 0) break;
            $use = min($leftover, $it['remaining']);
            $it['paid'] += $use;
            $it['remaining'] -= $use;
            $leftover -= $use;
        }
        unset($it);
        return $items;
    }

    /**
     * บิลค่าประกัน: ยอดในใบเสร็จที่เป็นแถว "เพิ่มรายการ" ตอนชำระ (ไม่ใช่รายการในบิล)
     * = ค่าใช้จ่ายเพิ่ม เหมือนค่าคีย์การ์ด — ไม่ใช่เงินประกัน และไม่ลดยอดค้างของบิล
     */
    public function depositAddedRowsPaid()
    {
        $items = collect($this->depositItemBreakdown());
        $receiptsNet = $this->receipt->where('ref_status_id', '!=', 6)->sum(fn ($r) => $r->total_amount);
        return max(0, $receiptsNet - ($items->sum('paid') - $items->sum('from_booking')));
    }
    public function getTotalELEAmountAttribute()
    {
        return $this->payment_list
                ->where('discount', 0)
                ->filter(function($item) {
                    return str_contains($item->title, 'ค่าไฟ');
                })
                ->sum('price');
    }
    public function getTotalWaterAmountAttribute()
    {
        return $this->payment_list
                ->where('discount', 0)
                ->filter(function($item) {
                    return str_contains($item->title, 'ค่าน้ำ (Water rate)');
                })
                ->sum('price');
    }
    public function previousMeter()
    {
        return $this->hasOne(Meter::class, 'ref_room_id', 'ref_room_id')
            ->where(function ($q) {
                $prevMonth = $this->month - 1;
                $prevYear = $this->year;

                if ($prevMonth <= 0) {
                    $prevMonth = 12;
                    $prevYear--;
                }

                $q->where('month', $prevMonth)
                ->where('year', $prevYear);
            });
    }
}
