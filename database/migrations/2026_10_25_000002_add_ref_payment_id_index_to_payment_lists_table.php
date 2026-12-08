<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_lists', function (Blueprint $table) {
            // relation payment_list ของ RentBill/Receipt ค้นด้วย ref_payment_id + document_type — เดิมไม่มี index ต้องสแกนทั้งตาราง
            $table->index(['ref_payment_id', 'document_type'], 'payment_lists_ref_payment_id_document_type_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_lists', function (Blueprint $table) {
            $table->dropIndex('payment_lists_ref_payment_id_document_type_index');
        });
    }
};
