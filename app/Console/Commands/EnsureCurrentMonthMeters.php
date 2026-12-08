<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\Meter;
use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnsureCurrentMonthMeters extends Command
{
    protected $signature = 'meters:ensure-current-month';

    protected $description = 'สร้างแถวมิเตอร์เดือนปัจจุบันให้ทุกห้องที่ยังไม่มี — ครอบทุกสาขา ไม่ผูกกับ ip_meter (safety net สำหรับห้องที่เพิ่งเพิ่มใหม่)';

    public function handle()
    {
        // 1. เดือนปัจจุบันตามปฏิทิน → ห้องทั้งหมด "ทุกสาขา" (ต่างจาก meters:sync-electricity ที่กรองเฉพาะสาขาที่มี ip_meter)
        //    หน้ามิเตอร์เปิดมาที่เดือนนี้ จึงยังต้องมีแถวครบแม้ถึงวันทำบิลแล้ว
        // 2. สาขาที่ถึงวันทำบิลแล้ว → เดือนถัดไปด้วย (App\Services\MeterPeriod) ทำหลังข้อ 1 เพื่อยกเลขจากแถวเดือนนี้
        $periods = [date('m') . '/' . date('Y') => null]; // null = ทุกห้อง, array = id สาขา
        foreach (Branch::whereNotNull('billing_date')->get() as $bra) {
            [$m, $y] = \App\Services\MeterPeriod::forBillingDate($bra->billing_date);
            if (!array_key_exists("{$m}/{$y}", $periods)) {
                $periods["{$m}/{$y}"] = [];
            }
            if ($periods["{$m}/{$y}"] !== null) {
                $periods["{$m}/{$y}"][] = $bra->id;
            }
        }

        foreach ($periods as $period => $branchIds) {
            [$month, $year] = explode('/', $period);
            $rooms = $branchIds === null
                ? Room::all()
                : Room::whereHas('floor.building', fn ($q) => $q->whereIn('ref_branch_id', $branchIds))->get();

            if ($this->ensurePeriod($rooms, $month, $year) === false) {
                return Command::FAILURE;
            }
        }

        // ลบแถวมิเตอร์ซ้ำ — วันที่ 1 คำสั่งนี้กับ meters:sync-electricity รันพร้อมกันแล้วสร้างแถวเดือนใหม่ซ้อนกัน
        // ไม่มีแถวซ้ำ → query เดียวแล้วจบ ; ลบไม่สำเร็จไม่ถือว่าคำสั่งนี้ล้มเหลว (แถวสร้างเสร็จแล้ว) รอบหน้าลองใหม่
        try {
            $dup = \App\Services\MeterDuplicateCleaner::run();
            if ($dup['deleted'] > 0) {
                Log::info('[meters:ensure-current-month] deleted duplicate meters', $dup);
                $this->info("Deleted {$dup['deleted']} duplicate meter(s).");
            }
        } catch (\Throwable $e) {
            Log::error('[meters:ensure-current-month] delete duplicates exception: ' . $e->getMessage());
            $this->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    /** สร้างแถวมิเตอร์เดือน $month/$year ให้ห้องที่ยังไม่มี ; คืน false ถ้าล้มเหลว */
    private function ensurePeriod($rooms, $month, $year): bool
    {
        // query ห้องที่มีแถวเดือนนี้แล้วครั้งเดียว (กัน N+1)
        $existing = Meter::where('month', $month)
                         ->where('year', $year)
                         ->pluck('ref_room_id')
                         ->flip();

        $created = 0;

        DB::beginTransaction();
        try {
            foreach ($rooms as $ro) {
                if (isset($existing[$ro->id])) {
                    continue; // มีแถวเดือนนี้แล้ว ไม่แตะ
                }

                // ยกเลขน้ำ/ไฟจากมิเตอร์ล่าสุดของห้องมาเป็นค่าเริ่มต้น (ห้องใหม่ที่ไม่เคยมี → 0)
                // เหมือน MeterController::create_current_month เดิม
                $latestMeter = Meter::where('ref_room_id', $ro->id)
                                    ->orderBy('year', 'desc')
                                    ->orderBy('month', 'desc')
                                    ->first();

                // Meter model มี $fillable แค่ ref_reason_id → ต้อง set property ตรงเพื่อ bypass fillable
                $meter = new Meter;
                $meter->ref_room_id      = $ro->id;
                $meter->month            = $month;
                $meter->year             = $year;
                $meter->water_unit       = $latestMeter?->water_unit ?? 0;
                $meter->electricity_unit = $latestMeter?->electricity_unit ?? 0;
                $meter->save();

                $created++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[meters:ensure-current-month] exception: ' . $e->getMessage());
            $this->error($e->getMessage());
            return false;
        }

        $this->info("Done. created {$created} meter(s) for {$month}/{$year}.");
        return true;
    }
}
