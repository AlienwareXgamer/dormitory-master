<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Invoice;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RbacAndBolaTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_admin_dashboard()
    {
        $response = $this->get('/home');
        $response->assertRedirect('/admin/login');
    }

    public function test_staff_cannot_access_admin_only_audit_logs()
    {
        $staff = Admin::create([
            'name' => 'Staff',
            'email' => 'staff@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $response = $this->actingAs($staff, 'admin')->get('/audit-logs');
        $response->assertStatus(403);
    }

    public function test_tenant_cannot_view_another_tenants_invoice_receipt()
    {
        $room = Room::create(['room_number' => 901, 'is_occupied' => true]);

        $tenantA = Tenant::create([
            'first_name' => 'Alice',
            'last_name' => 'A',
            'email' => 'alice@test.com',
            'password' => Hash::make('password'),
            'address' => 'Manila',
            'phone_number' => '09170000001',
            'status' => 'active',
            'tenant_status' => 'in_dormitory',
            'room_id' => $room->id,
        ]);

        $tenantB = Tenant::create([
            'first_name' => 'Bob',
            'last_name' => 'B',
            'email' => 'bob@test.com',
            'password' => Hash::make('password'),
            'address' => 'Manila',
            'phone_number' => '09170000002',
            'status' => 'active',
            'tenant_status' => 'in_dormitory',
            'room_id' => $room->id,
        ]);

        $invoiceB = Invoice::create([
            'invoice_number' => 'INV-TEST-B',
            'tenant_id' => $tenantB->id,
            'room_id' => $room->id,
            'billing_period' => '2026-12',
            'base_rent_centavos' => 500000,
            'total_centavos' => 500000,
            'due_date' => '2026-12-31',
            'status' => 'UNPAID',
        ]);

        $response = $this->actingAs($tenantA, 'tenant')->get("/tenant/invoices/{$invoiceB->id}/receipt");
        $response->assertStatus(403);
    }
}
