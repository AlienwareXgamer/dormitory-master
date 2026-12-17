<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnterpriseDormitoryTables extends Migration
{
    public function up()
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('address')->nullable();
            $table->timestamps();
        });

        Schema::create('floors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->onDelete('cascade');
            $table->integer('floor_number');
            $table->string('label')->nullable();
            $table->timestamps();
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->foreignId('floor_id')->nullable()->after('id')->constrained('floors')->onDelete('set null');
            $table->integer('capacity')->default(2)->after('room_number');
            $table->string('room_type')->default('standard')->after('capacity');
            $table->string('gender_policy')->default('mixed')->after('room_type');
            $table->string('status')->default('AVAILABLE')->after('gender_policy'); // AVAILABLE, OCCUPIED, MAINTENANCE, RESERVED
        });

        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('bed_code');
            $table->string('status')->default('AVAILABLE'); // AVAILABLE, OCCUPIED, MAINTENANCE, RESERVED
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->foreignId('bed_id')->nullable()->constrained('beds')->onDelete('set null');
            $table->date('start_date');
            $table->date('end_date');
            $table->bigInteger('monthly_rent_centavos')->default(0);
            $table->bigInteger('security_deposit_centavos')->default(0);
            $table->string('status')->default('ACTIVE'); // ACTIVE, RENEWED, TERMINATED, EXPIRED
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('billing_period'); // e.g. 2026-12
            $table->bigInteger('base_rent_centavos')->default(0);
            $table->bigInteger('electricity_centavos')->default(0);
            $table->bigInteger('water_centavos')->default(0);
            $table->bigInteger('late_fee_centavos')->default(0);
            $table->bigInteger('total_centavos')->default(0);
            $table->bigInteger('paid_centavos')->default(0);
            $table->date('due_date');
            $table->string('status')->default('UNPAID'); // UNPAID, PARTIAL, PAID, OVERDUE
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->bigInteger('amount_centavos');
            $table->string('payment_method')->default('GCASH'); // GCASH, QR_PH, BANK_TRANSFER, PAYMONGO, CASH
            $table->string('reference_number')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('status')->default('PENDING'); // PENDING, APPROVED, REJECTED
            $table->foreignId('reviewed_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('audience')->default('ALL'); // ALL, FLOOR, ROOM
            $table->string('target_value')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('inventory_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('item_name');
            $table->string('condition')->default('GOOD'); // GOOD, FAIR, DAMAGED, MISSING
            $table->integer('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('set null');
            $table->string('visitor_name');
            $table->string('purpose');
            $table->string('id_presented')->nullable();
            $table->timestamp('time_in');
            $table->timestamp('time_out')->nullable();
            $table->timestamps();
        });

        Schema::create('amenity_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('amenity'); // LAUNDRY, STUDY_ROOM, GYM
            $table->date('booking_date');
            $table->string('time_slot');
            $table->string('status')->default('CONFIRMED'); // CONFIRMED, CANCELLED
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('amenity_bookings');
        Schema::dropIfExists('visitor_logs');
        Schema::dropIfExists('inventory_assets');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('leases');
        Schema::dropIfExists('beds');
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropForeign(['floor_id']);
            $table->dropColumn(['floor_id', 'capacity', 'room_type', 'gender_policy', 'status']);
        });
        Schema::dropIfExists('floors');
        Schema::dropIfExists('buildings');
    }
}
