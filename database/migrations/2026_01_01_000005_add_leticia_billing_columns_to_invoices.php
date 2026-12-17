<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLeticiaBillingColumnsToInvoices extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->integer('elec_prev_reading')->default(0)->after('base_rent_centavos');
            $table->integer('elec_curr_reading')->default(0)->after('elec_prev_reading');
            $table->bigInteger('elec_rate_centavos')->default(1600)->after('elec_curr_reading');
            $table->integer('water_prev_reading')->default(0)->after('electricity_centavos');
            $table->integer('water_curr_reading')->default(0)->after('water_prev_reading');
            $table->bigInteger('water_rate_centavos')->default(9500)->after('water_curr_reading');
            $table->bigInteger('drinking_water_centavos')->default(10000)->after('water_centavos');
            $table->bigInteger('internet_fee_centavos')->default(0)->after('drinking_water_centavos');
            $table->boolean('internet_exempted')->default(false)->after('internet_fee_centavos');
            $table->bigInteger('maintenance_fee_centavos')->default(5000)->after('internet_exempted');
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'elec_prev_reading', 'elec_curr_reading', 'elec_rate_centavos',
                'water_prev_reading', 'water_curr_reading', 'water_rate_centavos',
                'drinking_water_centavos', 'internet_fee_centavos', 'internet_exempted',
                'maintenance_fee_centavos',
            ]);
        });
    }
}
