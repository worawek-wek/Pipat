<?php

namespace App\Services;

use App\Models\Meter;
use Illuminate\Support\Facades\DB;

/**
 * ลบแถวมิเตอร์ซ้ำ (ห้อง+เดือน+ปี เดียวกันมีมากกว่า 1 แถว) ทุกสาขา ทุกเดือน
 * ใช้ทั้งปุ่มหน้า branch/add (MeterController::delete_duplicates) และ meters:ensure-current-month
 *
 * สาเหตุ: วันที่ 1 meters:sync-electricity กับ meters:ensure-current-month รันพร้อมกัน ต่างคนต่างสร้างแถวเดือนใหม่
 * เก็บแถว id ต่ำสุด (แถวที่ sync อัปเดตเลขไฟ real-time ด้วย firstOrNew) ลบแถวที่เหลือ
 * ถ้าแถวที่จะลบถูกแก้ไขทีหลังแถวที่เก็บ (มีคนกรอกเลขน้ำในแถวนั้น) → ย้ายเลขน้ำมาใส่แถวที่เก็บก่อนลบ
 * แถวที่ลบสำรองไว้ในตาราง meters_dup_backup
 */
class MeterDuplicateCleaner
{
    /**
     * @param bool $preview true = แค่นับ ไม่ลบ
     * @return array ['rooms' => ห้องที่ซ้ำ, 'deleted' => แถวที่ลบ, 'water_moves' => ห้องที่ย้ายเลขน้ำ, 'detail' => [['month' => 'mm/yyyy', 'deleted' => n]]]
     */
    public static function run(bool $preview = false): array
    {
        // ปกติไม่มีแถวซ้ำ → query นี้ query เดียวแล้วจบ (~0.04 วินาที ที่ ~32,000 แถว)
        $groups = Meter::select('ref_room_id', 'year', 'month')
                        ->groupBy('ref_room_id', 'year', 'month')
                        ->havingRaw('COUNT(*) > 1')
                        ->get();

        if ($groups->isEmpty()) {
            return ['rooms' => 0, 'deleted' => 0, 'water_moves' => 0, 'detail' => []];
        }

        $rows = Meter::where(function ($q) use ($groups) {
                    foreach ($groups as $g) {
                        $q->orWhere(function ($w) use ($g) {
                            $w->where('ref_room_id', $g->ref_room_id)->where('year', $g->year)->where('month', $g->month);
                        });
                    }
                })
                ->orderBy('id')
                ->get()
                ->groupBy(fn ($m) => $m->ref_room_id.'-'.$m->year.'-'.$m->month);

        $detail = []; // [ปี*100+เดือน => จำนวนแถวที่ลบ]
        $delete_ids = [];
        $water_moves = []; // [id แถวที่เก็บ => เลขน้ำใหม่]
        foreach ($rows as $list) {
            $keep = $list->first();
            $others = $list->slice(1);

            // แถวที่ถูกแก้ไขล่าสุดในบรรดาแถวที่จะลบ (updated_at > created_at = มีคนแก้หลังสร้าง ; sync ไม่แตะแถวพวกนี้)
            // ย้ายเลขน้ำเมื่อแถวที่เก็บยังเป็นเลขยกมาจากเดือนก่อน (= ยังไม่มีใครกรอกเลขน้ำในแถวที่เก็บ)
            // ไม่เทียบ updated_at ของแถวที่เก็บ เพราะ sync อัปเดตเลขไฟแถวนั้นทุก 3 นาที updated_at จึงใหม่กว่าเสมอ
            $edited = $others->filter(fn ($m) => $m->updated_at > $m->created_at)->sortByDesc('updated_at')->first();
            // เลขที่กรอกต้องมากกว่าเลขยกมา (เลขมิเตอร์สะสม ลดลงไม่ได้) — กันแถวเลข 0 ที่ sync สร้างไปทับเลขจริง
            if ($edited && $edited->water_unit > $keep->water_unit) {
                $prev = Meter::where('ref_room_id', $keep->ref_room_id)
                             ->whereRaw('(year * 100 + month) < ?', [$keep->year * 100 + $keep->month])
                             ->orderByRaw('year * 100 + month DESC')
                             ->first();
                if ($keep->water_unit == ($prev->water_unit ?? 0)) {
                    $water_moves[$keep->id] = $edited->water_unit;
                }
            }

            foreach ($others as $m) {
                $delete_ids[] = $m->id;
                $period = $m->year * 100 + $m->month;
                $detail[$period] = ($detail[$period] ?? 0) + 1;
            }
        }
        ksort($detail);
        $detail = collect($detail)->map(fn ($n, $p) => ['month' => str_pad($p % 100, 2, '0', STR_PAD_LEFT).'/'.intdiv($p, 100), 'deleted' => $n])->values()->all();

        $result = ['rooms' => $rows->count(), 'deleted' => count($delete_ids), 'water_moves' => count($water_moves), 'detail' => $detail];
        if ($preview) {
            return $result;
        }

        // DDL ใน MySQL commit อัตโนมัติ → สร้างตารางสำรองก่อนเปิด transaction
        DB::statement('CREATE TABLE IF NOT EXISTS meters_dup_backup LIKE meters');

        DB::beginTransaction();
        try {
            foreach (array_chunk($delete_ids, 500) as $chunk) {
                DB::statement('INSERT IGNORE INTO meters_dup_backup SELECT * FROM meters WHERE id IN ('.implode(',', array_map('intval', $chunk)).')');
                Meter::whereIn('id', $chunk)->delete();
            }

            foreach ($water_moves as $keep_id => $water_unit) {
                $keep = Meter::find($keep_id);
                $keep->water_unit = $water_unit;
                $keep->save();
                IncompleteBillSync::sync($keep->ref_room_id, $keep->month, $keep->year);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $result;
    }
}
