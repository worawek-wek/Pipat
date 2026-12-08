<?php

namespace App\Console\Commands;

use App\Services\RentBillFineUpdater;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateRentBillFines extends Command
{
    protected $signature = 'bills:update-fines';

    protected $description = 'คำนวณค่าปรับเกินชำระของบิลค่าเช่าที่ยังไม่ชำระ (ทุกสาขา) ให้เป็นของวันนี้ — เดิมคิดทุกครั้งที่โหลดหน้าบิล';

    public function handle()
    {
        if (!RentBillFineUpdater::run()) {
            Log::error('[bills:update-fines] failed (rolled back)');
            $this->error('failed');
            return Command::FAILURE;
        }

        $this->info('Done.');
        return Command::SUCCESS;
    }
}
