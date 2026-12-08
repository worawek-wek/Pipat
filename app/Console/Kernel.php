<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // ดึงเลขมิเตอร์ไฟฟ้าจากเครื่อง real-time ทุก 3 นาที (เขียนลง DB เครื่องนี้)
        // รันทั้ง local และ server — server ต่อ IP 100.x ผ่าน Tailscale ได้แล้ว จึงดึงเองได้ ไม่ต้องรอ push
        // withoutOverlapping(10): ถ้ารอบก่อนยังไม่เสร็จ ข้ามรอบนี้ไป (กันรันซ้อนทับ), lock หมดอายุ 10 นาที
        $schedule->command('meters:sync-electricity')
                 ->everyThreeMinutes()
                 ->withoutOverlapping(10)
                 ->runInBackground();

        // สร้างแถวมิเตอร์เดือนปัจจุบันให้ห้องที่ยังไม่มี — ครอบทุกสาขา ไม่ผูกกับ ip_meter
        // safety net สำหรับสาขาที่ไม่มี ip_meter และห้องที่เพิ่งเพิ่มใหม่ (idempotent — ห้องที่มีแถวแล้วข้าม)
        $schedule->command('meters:ensure-current-month')
                 ->everyThirtyMinutes()
                 ->withoutOverlapping(10)
                 ->runInBackground();

        // สร้างบิลค่าเช่ารายเดือนอัตโนมัติ — รันรายชั่วโมงเป็น safety net
        // (idempotent — ห้องที่มีบิลเดือนนี้แล้วจะข้าม) ; trigger ทันทีอีกทีจาก SettingController::update_branch
        $schedule->command('bills:generate-monthly-rent')
                 ->hourly()
                 ->withoutOverlapping(15);

        // คำนวณค่าปรับเกินชำระของบิลค้างทุกสาขา — เดิมคิดทุกครั้งที่โหลดหน้าบิล (วนบิล 3,000+ ใบ หน้าช้ามาก)
        // ค่าปรับเปลี่ยนวันละครั้ง รายชั่วโมงพอ ; นาทีที่ 5 ไม่ให้ชนกับ generate-monthly-rent (นาทีที่ 0) ที่สร้างบิลใหม่
        $schedule->command('bills:update-fines')
                 ->hourlyAt(5)
                 ->withoutOverlapping(30);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
