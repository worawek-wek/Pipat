<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\Meter;
use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncElectricityMeters extends Command
{
    protected $signature = 'meters:sync-electricity';

    protected $description = 'ดึงเลขมิเตอร์ไฟฟ้าจากเครื่อง real-time ทุก branch ที่ตั้ง ip_meter แล้วบันทึกลงตาราง meters ของเดือนปัจจุบัน';

    public function handle()
    {
        $branches = Branch::where('ip_meter', '!=', '')->whereNotNull('ip_meter')->get();

        foreach ($branches as $bra) {
            // ถึงวันทำบิลของสาขาแล้ว → เลขไฟเข้าแถวเดือนถัดไป (App\Services\MeterPeriod)
            [$month, $year] = \App\Services\MeterPeriod::forBillingDate($bra->billing_date);

            $rooms = Room::whereHas('floor.building', function ($q) use ($bra) {
                $q->where('ref_branch_id', $bra->id);
            })->get();

            // เช็คก่อนว่าเปิด port ได้ไหม (กัน hang ถ้าเครื่องดับ)
            $connection = @fsockopen($bra->ip_meter, 7953, $errno, $errstr, 5);
            if (!is_resource($connection)) {
                Log::warning("[meters:sync-electricity] branch {$bra->id} ({$bra->ip_meter}) unreachable: $errstr ($errno)");
                $this->createZeroMeters($rooms, $month, $year);
                continue;
            }
            fclose($connection);

            try {
                $response = Http::timeout(10)->get('http://' . $bra->ip_meter . ':7953/getRealTimeData.aspx');

                if (!$response->successful()) {
                    Log::warning("[meters:sync-electricity] branch {$bra->id} HTTP " . $response->status());
                    $this->createZeroMeters($rooms, $month, $year);
                    continue;
                }

                $xmlObject  = simplexml_load_string($response->body());
                $array      = json_decode(json_encode($xmlObject), true);
                $electricity = $array['Meters']['Meter'] ?? [];

                if (empty($electricity)) {
                    Log::warning("[meters:sync-electricity] branch {$bra->id} no Meters in response");
                    $this->createZeroMeters($rooms, $month, $year);
                    continue;
                }

                foreach ($rooms as $ro) {
                    $filtered = array_filter($electricity, function ($item) use ($ro) {
                        return ($item['@attributes']['GroupName'] ?? null) == $ro->name;
                    });

                    if (empty($filtered)) {
                        // ห้องนี้ไม่มี GroupName ตรงในข้อมูลที่ดึงมา → สร้างแถวเลข 0 ถ้ายังไม่มี
                        $this->createZeroMeters([$ro], $month, $year);
                        continue;
                    }

                    $electricity_unit = reset($filtered)['Value'][0] ?? 0;

                    $meter = Meter::firstOrNew([
                        'ref_room_id' => $ro->id,
                        'month'       => $month,
                        'year'        => $year,
                    ]);

                    if (!$meter->exists) {
                        // เดือนใหม่ → ยก water_unit จากมิเตอร์ล่าสุดของห้องนี้มาเป็นค่าเริ่มต้น
                        // (ค่าน้ำไม่มี realtime sync ต้องอ่านสะสมจากเดิม) ถ้าห้องไม่เคยมี → 0
                        $latestMeter = Meter::where('ref_room_id', $ro->id)
                                            ->orderBy('year', 'desc')
                                            ->orderBy('month', 'desc')
                                            ->first();
                        $meter->water_unit = $latestMeter?->water_unit ?? 0;
                    }
                    // กำหนดค่าตรงๆ (Meter model มี $fillable แค่ ref_reason_id ตัวเดียว
                    // → firstOrNew กรองทิ้ง ต้อง set property ตรงเพื่อ bypass fillable)
                    $meter->ref_room_id      = $ro->id;
                    $meter->month            = $month;
                    $meter->year             = $year;
                    $meter->electricity_unit = $electricity_unit;
                    $meter->save();

                    // อัปเดตบิลไม่สมบูรณ์ของห้องนี้เดือนปัจจุบันให้ตรงกับเลขมิเตอร์ไฟล่าสุด
                    \App\Services\IncompleteBillSync::sync($ro->id, $month, $year);
                }

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error("[meters:sync-electricity] branch {$bra->id} exception: " . $e->getMessage());
                continue;
            }
        }

        $this->info('Done.');
        return Command::SUCCESS;
    }

    /**
     * สร้างแถวมิเตอร์เดือนนี้ให้ห้องที่ยังไม่มี โดยเลขน้ำ/ไฟ = 0
     * (ห้องที่ไม่มีเลขจากเครื่อง: เครื่องต่อไม่ได้ / ไม่มีห้องนี้ในเครื่อง)
     * แถวที่มีอยู่แล้วไม่แตะ — กันเลขจริงที่เคยดึงได้ถูกทับเป็น 0
     */
    private function createZeroMeters($rooms, $month, $year)
    {
        // รันทุก 3 นาที → query ห้องที่มีแถวแล้วครั้งเดียว ไม่ query ทีละห้อง
        $existing = Meter::whereIn('ref_room_id', collect($rooms)->pluck('id'))
                         ->where('month', $month)
                         ->where('year', $year)
                         ->pluck('ref_room_id')
                         ->flip();

        foreach ($rooms as $ro) {
            if (isset($existing[$ro->id])) {
                continue;
            }

            $meter = new Meter;
            $meter->ref_room_id      = $ro->id;
            $meter->month            = $month;
            $meter->year             = $year;
            $meter->water_unit       = 0;
            $meter->electricity_unit = 0;
            $meter->save();
        }
    }
}
