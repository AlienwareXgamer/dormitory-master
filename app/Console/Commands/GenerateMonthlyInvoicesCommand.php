<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class GenerateMonthlyInvoicesCommand extends Command
{
    protected $signature = 'billing:generate-invoices {--period=}';
    protected $description = 'Generate monthly rent invoices idempotently for active leases';

    public function handle()
    {
        $count = BillingService::generateMonthlyInvoices($this->option('period'));
        $this->info("Generated {$count} invoice(s).");
        return 0;
    }
}
