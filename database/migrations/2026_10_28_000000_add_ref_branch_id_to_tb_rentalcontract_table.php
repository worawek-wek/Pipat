<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * สัญญาเช่า (tb_rentalcontract) แยกตามสาขา — เดิมมีแถวเดียว (id 1) ใช้ร่วมกันทุกสาขา
     * แถวเดิมยกให้สาขาแรก แล้วคัดลอกค่าเดิมให้สาขาที่เหลือ สัญญาจึงพิมพ์ออกมาเหมือนเดิมจนกว่าแต่ละสาขาจะแก้เอง
     */
    public function up(): void
    {
        if (!Schema::hasColumn('tb_rentalcontract', 'ref_branch_id')) {
            Schema::table('tb_rentalcontract', function (Blueprint $table) {
                $table->integer('ref_branch_id')->nullable()->after('id');
                $table->index('ref_branch_id');
            });
        }

        $template = DB::table('tb_rentalcontract')->whereNull('ref_branch_id')->orderBy('id')->first();
        if (!$template) {
            return;
        }

        $branch_ids = DB::table('branchs')->orderBy('id')->pluck('id');
        if ($branch_ids->isEmpty()) {
            return;
        }

        DB::table('tb_rentalcontract')->where('id', $template->id)->update(['ref_branch_id' => $branch_ids->first()]);

        foreach ($branch_ids->slice(1) as $branch_id) {
            if (DB::table('tb_rentalcontract')->where('ref_branch_id', $branch_id)->exists()) {
                continue;
            }
            $row = (array) $template;
            unset($row['id']);
            $row['ref_branch_id'] = $branch_id;
            $row['created_at'] = now();
            $row['updated_at'] = now();
            DB::table('tb_rentalcontract')->insert($row);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $first = DB::table('tb_rentalcontract')->orderBy('id')->value('id');
        DB::table('tb_rentalcontract')->where('id', '!=', $first)->delete();

        Schema::table('tb_rentalcontract', function (Blueprint $table) {
            $table->dropIndex(['ref_branch_id']);
            $table->dropColumn('ref_branch_id');
        });
    }
};
