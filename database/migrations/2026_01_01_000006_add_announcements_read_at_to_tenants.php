<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAnnouncementsReadAtToTenants extends Migration
{
    public function up()
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->timestamp('announcements_read_at')->nullable()->after('privacy_consent_at');
        });
    }

    public function down()
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('announcements_read_at');
        });
    }
}
