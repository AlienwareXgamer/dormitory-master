<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditLogsTables extends Migration
{
    public function up()
    {
        // RA 10173 / NPC Circular 2023-06: Security Audit Logs (12-month retention)
        Schema::create('security_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor_type')->nullable(); // admin, staff, tenant, system
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('event'); // login_success, login_failed, logout, role_change, billing_mutation, etc.
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->text('metadata')->nullable();
            $table->timestamp('retain_until')->nullable();
            $table->timestamps();
        });

        // Operational Activity Logs (90-day retention)
        Schema::create('operational_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor_type')->nullable();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('details')->nullable();
            $table->timestamp('retain_until')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('security_audit_logs');
        Schema::dropIfExists('operational_activity_logs');
    }
}
