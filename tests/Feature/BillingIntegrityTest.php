<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\BillingService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BillingIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_centavo_billing_and_proration_calculations()
    {
        $total = BillingService::calculateTotalCentavos(500000, 85000, 25000, 10000);
        $this->assertSame(620000, $total);

        $prorated = BillingService::calculateProratedCentavos(600000, 15, 30);
        $this->assertSame(300000, $prorated);

        $leticia = BillingService::calculateLeticiaStatement(
            750000, 4524, 4605, 1600, 84, 85, 9500, 10000, 0, true, 5000
        );
        $this->assertSame(904100, $leticia['total_centavos']);
    }

    public function test_finalized_invoice_cannot_be_deleted_due_to_immutable_ledger_trigger()
    {
        $room = Room::create(['room_number' => 902, 'is_occupied' => true]);
        $tenant = Tenant::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'ledger@test.com',
            'password' => Hash::make('password'),
            'address' => 'Manila',
            'phone_number' => '09170000003',
            'status' => 'active',
            'tenant_status' => 'in_dormitory',
            'room_id' => $room->id,
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-IMMUTABLE-1',
            'tenant_id' => $tenant->id,
            'room_id' => $room->id,
            'billing_period' => '2026-12',
            'base_rent_centavos' => 500000,
            'total_centavos' => 500000,
            'due_date' => '2026-12-31',
            'status' => 'UNPAID',
            'finalized_at' => now(),
        ]);

        $this->expectException(QueryException::class);
        $invoice->delete();
    }
}
