<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class IncomeExpenses extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name',
    ];

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $table = 'income_expenses';

    const TYPE_INCOME   = 1;
    const TYPE_EXPENSES = 2;

    /** ประเภท (type) -> สิทธิ์ดูข้อมูล */
    const VIEW_PERMISSION_BY_TYPE = [
        self::TYPE_INCOME   => Permission::INCOME_VIEW,
        self::TYPE_EXPENSES => Permission::EXPENSES_VIEW,
    ];

    /** ประเภทที่ผู้ใช้ปัจจุบันมีสิทธิ์ดู */
    public static function viewable_types()
    {
        return array_keys(array_filter(self::VIEW_PERMISSION_BY_TYPE, function ($permission_id) {
            return Gate::allows('permission', $permission_id);
        }));
    }

    public static function can_view_type($type)
    {
        return in_array($type, self::viewable_types());
    }

    /** กรองเฉพาะรายการที่ผู้ใช้ปัจจุบันมีสิทธิ์ดู (ถูกปิดทั้งสองประเภท = ไม่เห็นอะไรเลย) */
    public function scopeViewable($query)
    {
        return $query->whereIn($this->qualifyColumn('type'), self::viewable_types());
    }

    /**
     * รายละเอียดการชำระเงิน (ตาราง / Excel / PDF ของหน้า รายรับ-รายจ่าย)
     * ใบเสร็จที่ผูกไว้มีช่องทาง → ใช้ของใบเสร็จ (วันที่ชำระ, ธนาคาร, แบ่งจ่าย) ไม่มี → ใช้ช่องทางของรายการเอง
     * คืนรูปแบบเดียวกับ Receipt::paymentDetail()
     */
    public function paymentDetail(): array
    {
        if ($this->receipt && $this->receipt->payment_channel) {
            return $this->receipt->paymentDetail();
        }
        return [
            'channel' => [1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'][$this->payment_channel] ?? null,
            'split'   => false,
            'date'    => null,
            'bank'    => null,
        ];
    }

    /** paymentDetail() เป็นข้อความหลายบรรทัด (Excel / PDF), ไม่มีข้อมูล = '-' */
    public function paymentDetailText(string $sep = "\n"): string
    {
        $pd = $this->paymentDetail();
        $lines = array_filter([
            $pd['channel'] ? $pd['channel'] . ($pd['split'] ? ' (แบ่งจ่าย)' : '') : null,
            $pd['date'],
            $pd['bank'],
        ]);
        return $lines ? implode($sep, $lines) : '-';
    }

    /**
     * filter ของหน้า รายรับ-รายจ่าย (ค้นหา / หมวดหมู่ / ประเภท / ช่วงเดือน)
     * ใช้ร่วมกันทั้ง ตาราง, การ์ดสรุปยอด, Excel, PDF ให้ผลตรงกัน
     */
    public function scopeFilter($query, $request)
    {
        if (@$request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('label', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('receipt', function ($r) use ($request) {
                      $r->where('receipt_number', 'LIKE', '%' . $request->search . '%');
                  });
            });
        }

        if (@$request->ref_category_id && $request->ref_category_id != "all") {
            $query->whereHas('receipt', function ($r) use ($request) {
                $r->where('ref_type_id', $request->ref_category_id);
            });
        }

        if (@$request->type && $request->type != "all") {
            $query->where('type', $request->type);
        }

        // ช่องทางการชำระ 1 เงินสด / 2 โอนเงิน / 3 หักจากเงินประกัน
        // รายการที่ไม่ได้บันทึกช่องทางเอง (0 เช่น รับชำระค่าเช่า) ใช้ช่องทางของใบเสร็จที่ผูกไว้
        if (@$request->filter_payment_channel && $request->filter_payment_channel != "all") {
            $channel = $request->filter_payment_channel;
            $query->where(function ($q) use ($channel) {
                $q->where($this->qualifyColumn('payment_channel'), $channel)
                  ->orWhere(function ($q2) use ($channel) {
                      $q2->where($this->qualifyColumn('payment_channel'), 0)
                         ->whereHas('receipt', function ($r) use ($channel) {
                             $r->where('payment_channel', $channel);
                         });
                  });
            });
        }

        [$from, $to] = self::filterDateRange($request);
        if ($from) {
            $query->whereBetween($this->qualifyColumn('date'), [$from, $to]);
        }

        return $query;
    }

    /**
     * ช่วงวันที่จาก filter: เลือกเดือน (month) 1 เดือน + วันที่ from_date ถึง to_date ภายในเดือนนั้นเท่านั้น
     * วันที่ว่าง/อยู่นอกเดือน → ใช้วันแรก/วันสุดท้ายของเดือน, ไม่เลือกเดือน → [null, null] (ไม่กรองวันที่)
     */
    public static function filterDateRange($request): array
    {
        $month = @$request->month;
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            return [null, null];
        }

        $first = $month . '-01';
        $last  = date('Y-m-t', strtotime($first));

        $from = @$request->from_date;
        $to   = @$request->to_date;
        if (!$from || $from < $first || $from > $last) $from = $first;
        if (!$to || $to < $first || $to > $last) $to = $last;
        if ($from > $to) $to = $from;

        return [$from, $to];
    }

    public function category()
    {
        return $this->hasOne('App\Models\Category', 'id', 'ref_category_id');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'ref_user_id');
    }
    public function room()
    {
        return $this->hasOne('App\Models\Room', 'id', 'ref_room_id')->withTrashed(); // ห้องถูกลบแล้วยังแสดงประวัติ
    }
    public function branch()
    {
        return $this->hasOne('App\Models\Branch', 'id', 'ref_branch_id');
    }
    public function receipt()
    {
        return $this->hasOne('App\Models\Receipt', 'id', 'ref_receipt_id');
    }
    public function payment_list()
    {
        return $this->hasMany('App\Models\IncomeList', 'ref_payment_id', 'id');
    }
    // ความสัมพันธ์ใหม่ (จาก ref_payment_id => ref_receipt_id)
    public function receipt_payment_list()
    {
        return $this->hasMany('App\Models\PaymentList', 'ref_payment_id', 'ref_receipt_id')->where('document_type', 2);
    }
    // ✅ ใช้ตัวนี้เป็นค่า default
    public function getTotalAmountAttribute()
    {
        $lists = $this->payment_list;

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return $total - $discount;
    }

    /**
     * ผูกกับ "ใบย้ายออก" (ใบเสร็จสรุปย้ายออก ref_type_id 7)
     * ยอดใบนี้ = เงินประกัน − รายการหัก → ติดลบ = เก็บเงินผู้เช่าเพิ่ม (รายรับ) / บวก = คืนเงินประกัน (รายจ่าย)
     * จึงต้องกลับเครื่องหมายเมื่อนับเป็นรายรับ (เหมือน confirm_by_ceo ใน Controller)
     */
    public function isManualExpense(): bool
    {
        // รายจ่ายที่เพิ่มจากฟอร์ม "เพิ่มรายจ่าย" (IncomeExpensesController::store): ใบเสร็จที่ผูกไว้ไม่มีประเภท/สัญญา/บิล
        // รายจ่ายที่ระบบสร้างเอง (ใบย้ายออก, ยกเลิกใบเสร็จ ฯลฯ) ผูกกับใบเสร็จจริงของสัญญา → ห้ามแก้ไขจากหน้านี้
        return (int) $this->type === self::TYPE_EXPENSES
            && $this->receipt
            && (int) $this->receipt->ref_type_id === 0
            && (int) $this->receipt->ref_contract_id === 0
            && (int) $this->receipt->ref_rent_bill_id === 0;
    }

    public function isMoveOutSummary(): bool
    {
        return $this->receipt && (int) $this->receipt->ref_type_id === 7;
    }

    /**
     * "ใบย้ายออก" ของผู้เช่าหนี (receipts.move_out_type 2) — ความหมายของยอดกลับด้านกับย้ายออกปกติ:
     * ยอดบวก (เงินประกันเหลือหลังหักหนี้) = หอพักได้รับเงินประกัน (รายรับ) ไม่ได้คืนผู้เช่า / ยอดลบ = หนี้สูญ (รายจ่าย)
     */
    public function isBadDebtMoveOutSummary(): bool
    {
        return $this->isMoveOutSummary() && (int) $this->receipt->move_out_type === 2;
    }

    /** ยอดรายรับที่แสดง/รวม (ตาราง, รายละเอียด, Excel, PDF) — ใบย้ายออกที่เก็บเงินเพิ่มเป็นบวก ไม่ติดลบ */
    public function getIncomeAmountAttribute()
    {
        if (!$this->receipt) {
            return $this->total_amount;
        }
        $total = $this->receipt->total_amount;
        if ($this->isBadDebtMoveOutSummary()) {
            return $total; // ผู้เช่าหนี: ยอดบวก = หอพักได้รับเงินประกัน (รายรับ)
        }
        return $this->isMoveOutSummary() ? -$total : $total;
    }

    // ✅ หากคุณยังอยากดึงยอดรวมจาก payment_list แบบเก่า
    public function getTotalFromPaymentList()
    {
        $lists = $this->receipt_payment_list;

        $total = $lists->where('discount', 0)->sum('price');
        $discount = $lists->where('discount', 1)->sum('price');

        return ($this->isMoveOutSummary() && !$this->isBadDebtMoveOutSummary()) ? $discount - $total : $total - $discount;
    }
    public function getTotalFromPaymentListAttribute()
    {
        return $this->getTotalFromPaymentList();
    }
}
