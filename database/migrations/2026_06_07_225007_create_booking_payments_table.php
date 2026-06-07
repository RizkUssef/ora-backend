<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('booking_payments', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->default('CASH');
            $table->string('payment_date');
            $table->string('reference_number', 100)->nullable()->default('NULL');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->foreign('booking_id', 'fk_bp_booking')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('booking_payments');
    }
};
