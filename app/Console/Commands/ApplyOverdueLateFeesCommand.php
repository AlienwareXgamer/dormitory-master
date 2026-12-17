<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class ApplyOverdueLateFeesCommand extends Command
{
    protected $signature = 'billing:apply-late-fees';
    protected $description = 'Mark overdue invoices and apply late fees idempotently';

    public function handle()
    {
        $count = BillingService::applyOverdueLateFees();
        $this->info("Updated {$count} overdue invoice(s).");
        return 0;
    }
}
