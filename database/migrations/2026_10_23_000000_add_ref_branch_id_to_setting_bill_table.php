<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * หัวบิล (setting_bill) แยกตามสาขา — เดิมมีแถวเดียว (id 1) ใช้ร่วมกันทุกสาขา
     * แถวเดิมยกให้สาขาแรก แล้วคัดลอกค่าเดิมให้สาขาที่เหลือ เอกสารจึงพิมพ์ออกมาเหมือนเดิมจนกว่าแต่ละสาขาจะแก้เอง
     */
    public function up(): void
    {
        if (!Schema::hasColumn('setting_bill', 'ref_branch_id')) {
            Schema::table('setting_bill', function (Blueprint $table) {
                $table->integer('ref_branch_id')->nullable()->after('id');
                $table->index('ref_branch_id');
            });
        }

        $template = DB::table('setting_bill')->whereNull('ref_branch_id')->orderBy('id')->first();
        if (!$template) {
            return;
        }

        $branch_ids = DB::table('branchs')->orderBy('id')->pluck('id');
        if ($branch_ids->isEmpty()) {
            return;
        }

        DB::table('setting_bill')->where('id', $template->id)->update(['ref_branch_id' => $branch_ids->first()]);

        foreach ($branch_ids->slice(1) as $branch_id) {
            if (DB::table('setting_bill')->where('ref_branch_id', $branch_id)->exists()) {
                continue;
            }
            $row = (array) $template;
            unset($row['id']);
            $row['ref_branch_id'] = $branch_id;
            $row['created_at'] = now();
            $row['updated_at'] = now();
            DB::table('setting_bill')->insert($row);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $first = DB::table('setting_bill')->orderBy('id')->value('id');
        DB::table('setting_bill')->where('id', '!=', $first)->delete();

        Schema::table('setting_bill', function (Blueprint $table) {
            $table->dropIndex(['ref_branch_id']);
            $table->dropColumn('ref_branch_id');
        });
    }
};
