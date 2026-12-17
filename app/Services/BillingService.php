<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Lease;
use Carbon\Carbon;

class BillingService
{
    public static function calculateTotalCentavos(int $baseRent, int $electricity, int $water, int $lateFee = 0): int
    {
        return max(0, $baseRent) + max(0, $electricity) + max(0, $water) + max(0, $lateFee);
    }

    public static function calculateLeticiaStatement(
        int $baseRentCentavos,
        int $elecPrev,
        int $elecCurr,
        int $elecRateCentavos,
        int $waterPrev,
        int $waterCurr,
        int $waterRateCentavos,
        int $drinkingWaterCentavos = 10000,
        int $internetFeeCentavos = 0,
        bool $internetExempted = false,
        int $maintenanceFeeCentavos = 5000,
        int $lateFeeCentavos = 0
    ): array {
        $elecDiff = max(0, $elecCurr - $elecPrev);
        $electricityCentavos = $elecDiff * max(0, $elecRateCentavos);

        $waterDiff = max(1, $waterCurr - $waterPrev); // min. 1 cu.
        $waterCentavos = $waterDiff * max(0, $waterRateCentavos);

        $internetCentavos = $internetExempted ? 0 : max(0, $internetFeeCentavos);

        $totalCentavos = max(0, $baseRentCentavos)
            + $electricityCentavos
            + $waterCentavos
            + max(0, $drinkingWaterCentavos)
            + $internetCentavos
            + max(0, $maintenanceFeeCentavos)
            + max(0, $lateFeeCentavos);

        return [
            'elec_diff' => $elecDiff,
            'electricity_centavos' => $electricityCentavos,
            'water_diff' => $waterDiff,
            'water_centavos' => $waterCentavos,
            'internet_fee_centavos' => $internetCentavos,
            'total_centavos' => $totalCentavos,
        ];
    }

    public static function calculateProratedCentavos(int $monthlyRentCentavos, int $daysStayed, int $daysInMonth): int
    {
        if ($daysInMonth <= 0 || $daysStayed <= 0) {
            return 0;
        }
        return (int) round(($monthlyRentCentavos * min($daysStayed, $daysInMonth)) / $daysInMonth);
    }

    public static function generateMonthlyInvoices(?string $billingPeriod = null): int
    {
        $period = $billingPeriod ?? now()->format('Y-m');
        $dueDate = Carbon::parse($period . '-01')->endOfMonth()->toDateString();
        $created = 0;

        $activeLeases = Lease::where('status', 'ACTIVE')->get();

        foreach ($activeLeases as $lease) {
            $invoiceNumber = 'INV-' . str_replace('-', '', $period) . '-' . $lease->tenant_id;

            $exists = Invoice::where('invoice_number', $invoiceNumber)->exists();
            if ($exists) {
                continue;
            }

            $total = self::calculateTotalCentavos((int) $lease->monthly_rent_centavos, 0, 0, 0);

            Invoice::create([
                'invoice_number' => $invoiceNumber,
                'tenant_id' => $lease->tenant_id,
                'room_id' => $lease->room_id,
                'billing_period' => $period,
                'base_rent_centavos' => $lease->monthly_rent_centavos,
                'electricity_centavos' => 0,
                'water_centavos' => 0,
                'late_fee_centavos' => 0,
                'total_centavos' => $total,
                'paid_centavos' => 0,
                'due_date' => $dueDate,
                'status' => 'UNPAID',
                'finalized_at' => now(),
            ]);

            $created++;
        }

        return $created;
    }

    public static function applyOverdueLateFees(int $lateFeeCentavos = 25000): int
    {
        $today = now()->toDateString();
        $updated = 0;

        $overdueInvoices = Invoice::whereIn('status', ['UNPAID', 'PARTIAL'])
            ->where('due_date', '<', $today)
            ->get();

        foreach ($overdueInvoices as $invoice) {
            if ($invoice->late_fee_centavos === 0) {
                $invoice->late_fee_centavos = $lateFeeCentavos;
                $invoice->total_centavos = self::calculateTotalCentavos(
                    (int) $invoice->base_rent_centavos,
                    (int) $invoice->electricity_centavos,
                    (int) $invoice->water_centavos,
                    $lateFeeCentavos
                );
            }
            $invoice->status = 'OVERDUE';
            $invoice->save();
            $updated++;
        }

        return $updated;
    }
}
