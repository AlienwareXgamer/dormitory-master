<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendingBillsTable extends Migration
{
    public function up()
    {
        Schema::create('pending_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('room_id');
            $table->string('tenant_name')->nullable();
            $table->decimal('electricity', 8, 2)->default(0);
            $table->decimal('water', 8, 2)->default(0);
            $table->decimal('rent', 8, 2)->default(0);
            $table->decimal('total_amount', 8, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_bills');
    }
}
