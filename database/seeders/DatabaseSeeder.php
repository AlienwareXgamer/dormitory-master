<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Announcement;
use App\Models\Aroom;
use App\Models\Bed;
use App\Models\Building;
use App\Models\Floor;
use App\Models\InventoryAsset;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Roomed;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@dormitory.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        Admin::firstOrCreate(
            ['email' => 'staff@dormitory.com'],
            [
                'name' => 'Dormitory Staff',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        $building = Building::firstOrCreate(
            ['code' => 'BLDG-A'],
            ['name' => 'Main Dormitory Building A', 'address' => '123 University Ave, Manila']
        );

        $floor1 = Floor::firstOrCreate(
            ['building_id' => $building->id, 'floor_number' => 1],
            ['label' => '1st Floor']
        );

        $floor2 = Floor::firstOrCreate(
            ['building_id' => $building->id, 'floor_number' => 2],
            ['label' => '2nd Floor']
        );

        foreach (range(101, 110) as $roomNumber) {
            $floor = $roomNumber <= 105 ? $floor1 : $floor2;
            $room = Room::firstOrCreate(
                ['room_number' => $roomNumber],
                [
                    'floor_id' => $floor->id,
                    'capacity' => 2,
                    'room_type' => 'standard',
                    'gender_policy' => 'mixed',
                    'status' => 'AVAILABLE',
                    'is_occupied' => false,
                    'has_pending_bills' => false,
                ]
            );

            Bed::firstOrCreate(['room_id' => $room->id, 'bed_code' => $roomNumber . '-A'], ['status' => 'AVAILABLE']);
            Bed::firstOrCreate(['room_id' => $room->id, 'bed_code' => $roomNumber . '-B'], ['status' => 'AVAILABLE']);

            InventoryAsset::firstOrCreate(
                ['room_id' => $room->id, 'item_name' => 'Bed Frame & Mattress'],
                ['condition' => 'GOOD', 'quantity' => 2]
            );
            InventoryAsset::firstOrCreate(
                ['room_id' => $room->id, 'item_name' => 'Study Desk & Chair'],
                ['condition' => 'GOOD', 'quantity' => 2]
            );

            Roomed::firstOrCreate(['room_number' => $roomNumber], ['is_reserved' => false]);
            Aroom::firstOrCreate(['room_number' => $roomNumber], ['is_archived' => false]);
        }

        // Sample Resident Account
        $room101 = Room::where('room_number', 101)->first();
        if ($room101) {
            $tenant = Tenant::firstOrCreate(
                ['email' => 'tenant@dormitory.com'],
                [
                    'first_name' => 'Juan',
                    'last_name' => 'Dela Cruz',
                    'password' => Hash::make('password'),
                    'address' => 'Quezon City, Metro Manila',
                    'phone_number' => '09171234567',
                    'guardian_name' => 'Maria Dela Cruz',
                    'guardian_phone' => '09181234567',
                    'status' => 'active',
                    'tenant_status' => 'in_dormitory',
                    'room_id' => $room101->id,
                    'privacy_consent_at' => now(),
                ]
            );

            $room101->update(['is_occupied' => true, 'status' => 'OCCUPIED']);

            $bedA = Bed::where('room_id', $room101->id)->where('bed_code', '101-A')->first();
            if ($bedA) {
                $bedA->update(['status' => 'OCCUPIED', 'tenant_id' => $tenant->id]);
            }

            Lease::firstOrCreate(
                ['tenant_id' => $tenant->id, 'room_id' => $room101->id],
                [
                    'bed_id' => $bedA ? $bedA->id : null,
                    'start_date' => now()->startOfMonth()->toDateString(),
                    'end_date' => now()->addMonths(6)->toDateString(),
                    'monthly_rent_centavos' => 500000, // PHP 5,000.00
                    'security_deposit_centavos' => 500000,
                    'status' => 'ACTIVE',
                ]
            );

            Invoice::firstOrCreate(
                ['invoice_number' => 'INV-' . now()->format('Ym') . '-' . $tenant->id],
                [
                    'tenant_id' => $tenant->id,
                    'room_id' => $room101->id,
                    'billing_period' => now()->format('Y-m'),
                    'base_rent_centavos' => 750000,
                    'elec_prev_reading' => 4524,
                    'elec_curr_reading' => 4605,
                    'elec_rate_centavos' => 1600,
                    'electricity_centavos' => 129600,
                    'water_prev_reading' => 84,
                    'water_curr_reading' => 85,
                    'water_rate_centavos' => 9500,
                    'water_centavos' => 9500,
                    'drinking_water_centavos' => 10000,
                    'internet_fee_centavos' => 0,
                    'internet_exempted' => true,
                    'maintenance_fee_centavos' => 5000,
                    'late_fee_centavos' => 0,
                    'total_centavos' => 904100, // PHP 9,041.00
                    'paid_centavos' => 0,
                    'due_date' => now()->endOfMonth()->toDateString(),
                    'status' => 'UNPAID',
                    'finalized_at' => now(),
                ]
            );
        }

        Announcement::firstOrCreate(
            ['title' => 'Welcome to the New Semester'],
            [
                'body' => 'Please ensure all monthly utility and rent invoices are settled on or before the due date via QR Ph or GCash.',
                'audience' => 'ALL',
                'created_by' => $admin->id,
            ]
        );
    }
}
