<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRbacAndMfaColumns extends Migration
{
    public function up()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('role')->default('admin')->after('password');
            $table->boolean('mfa_enabled')->default(false)->after('role');
            $table->string('mfa_secret')->nullable()->after('mfa_enabled');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            $table->rememberToken();
            $table->timestamp('privacy_consent_at')->nullable()->after('tenant_status');
            $table->string('guardian_name')->nullable()->after('privacy_consent_at');
            $table->string('guardian_phone')->nullable()->after('guardian_name');
            $table->string('id_document_path')->nullable()->after('guardian_phone');
        });
    }

    public function down()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['role', 'mfa_enabled', 'mfa_secret']);
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['password', 'remember_token', 'privacy_consent_at', 'guardian_name', 'guardian_phone', 'id_document_path']);
        });
    }
}
