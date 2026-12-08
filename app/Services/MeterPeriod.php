<?php

namespace App\Services;

/**
 * เดือนของมิเตอร์ที่กำลังรับเลขอยู่ (เดือนที่ sync เลขไฟ real-time / สร้างแถวมิเตอร์ใหม่)
 * - ถึง "วันทำบิล" (branches.billing_date) แล้ว → เดือนถัดไป (เช่น ตั้ง 24 → ตั้งแต่ 24/11 เลขไฟเข้าแถวเดือน 12)
 *   บิลเดือนนี้สร้างวันทำบิลจากแถวเดือนนี้ ซึ่งหยุดรับเลขไฟตั้งแต่ต้นวันทำบิล
 * - เดือนที่มีวันน้อยกว่า billing_date (เช่น ตั้ง 31 แต่ ก.พ.) → ตัดรอบวันสุดท้ายของเดือน
 * - สาขาไม่ได้ตั้ง billing_date → เดือนปัจจุบันตามปฏิทิน (เหมือนเดิม)
 * หน้ามิเตอร์ยังเปิดมาที่เดือนปัจจุบันตามปฏิทิน ไม่ได้ใช้ค่านี้
 */
class MeterPeriod
{
    /** @return array{0: string, 1: string} [เดือน 2 หลัก, ปี] */
    public static function forBillingDate($billingDate): array
    {
        $billingDate = (int) $billingDate;

        if ($billingDate >= 1 && (int) date('j') >= min($billingDate, (int) date('t'))) {
            $next = strtotime('first day of next month');
            return [date('m', $next), date('Y', $next)];
        }

        return [date('m'), date('Y')];
    }
}
