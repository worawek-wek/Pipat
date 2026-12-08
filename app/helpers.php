<?php

if (!function_exists('money_format_th')) {
    // แสดงยอดเงิน: มีเศษสตางค์ → 2 ตำแหน่ง (1,500.50), ไม่มีเศษ → จำนวนเต็ม (1,500)
    function money_format_th($amount)
    {
        $amount = round((float) $amount, 2);
        return number_format($amount, floor($amount) == $amount ? 0 : 2);
    }
}
