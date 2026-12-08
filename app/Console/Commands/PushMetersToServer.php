<?php

namespace App\Console\Commands;

use App\Models\Branch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PushMetersToServer extends Command
{
    protected $signature = 'meters:push-to-server';

    protected $description = 'อ่านเลขมิเตอร์ไฟจากเครื่อง real-time ทุกสาขาที่มี ip_meter แล้วยิงขึ้น server (kittinakornplace.com) — รันเฉพาะเครื่อง collector';

    public function handle()
    {
        $url = config('services.meter_push.url');
        $key = config('services.meter_push.key');

        if (empty($url) || empty($key)) {
            $this->error('ยังไม่ได้ตั้ง METER_PUSH_URL / METER_PUSH_KEY ใน .env');
            return Command::FAILURE;
        }

        // IP ไม่ซ้ำ — หลายสาขาอาจใช้ IP เดียวกัน (เช่น แพรกษา/เรวัติ) อ่านครั้งเดียวพอ
        $ips = Branch::whereNotNull('ip_meter')
                     ->where('ip_meter', '!=', '')
                     ->pluck('ip_meter')
                     ->unique()
                     ->values();

        $pushed = 0;
        $failed = 0;

        // ยิงทีละ IP (ทีละสาขา) — request เล็ก จบทัน + สาขาไหนพังไม่ลากสาขาอื่นล้ม
        foreach ($ips as $ip) {
            // เช็ค port ก่อน กัน hang ถ้าเครื่องดับ
            $connection = @fsockopen($ip, 7953, $errno, $errstr, 5);
            if (!is_resource($connection)) {
                Log::warning("[meters:push-to-server] {$ip} unreachable: {$errstr} ({$errno})");
                $failed++;
                continue;
            }
            fclose($connection);

            // อ่านจากเครื่องมิเตอร์
            try {
                $response = Http::timeout(10)->get("http://{$ip}:7953/getRealTimeData.aspx");
                if (!$response->successful()) {
                    Log::warning("[meters:push-to-server] {$ip} HTTP " . $response->status());
                    $failed++;
                    continue;
                }

                $array  = json_decode(json_encode(simplexml_load_string($response->body())), true);
                $meters = $array['Meters']['Meter'] ?? [];

                if (empty($meters)) {
                    Log::warning("[meters:push-to-server] {$ip} no Meters in response");
                    $failed++;
                    continue;
                }
            } catch (\Throwable $e) {
                Log::error("[meters:push-to-server] {$ip} read exception: " . $e->getMessage());
                $failed++;
                continue;
            }

            // ยิงขึ้น server เฉพาะ IP นี้ (timeout สูงเพราะฝั่ง server ต้อง sync บิลต่อห้อง)
            try {
                $res = Http::timeout(120)
                           ->withHeaders(['X-Api-Key' => $key])
                           ->post($url, ['readings' => [['ip' => $ip, 'meters' => $meters]]]);

                if ($res->successful()) {
                    $pushed++;
                    $this->info("{$ip} -> " . $res->body());
                } else {
                    $failed++;
                    Log::error("[meters:push-to-server] {$ip} server HTTP " . $res->status() . ' ' . $res->body());
                    $this->error("{$ip} -> server ตอบ " . $res->status());
                }
            } catch (\Throwable $e) {
                $failed++;
                Log::error("[meters:push-to-server] {$ip} push exception: " . $e->getMessage());
                $this->error("{$ip} -> " . $e->getMessage());
            }
        }

        $this->info("Done. pushed {$pushed} ip(s), failed {$failed}.");
        return $failed > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
