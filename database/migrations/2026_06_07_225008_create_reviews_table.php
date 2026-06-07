<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable()->default('NULL');
            $table->unsignedBigInteger('event_type_id')->nullable()->default('NULL');
            $table->string('client_name', 150);
            $table->string('couple_names', 200)->nullable()->default('NULL');
            $table->string('event_date')->nullable()->default('NULL');
            $table->integer('rating')->default('5');
            $table->text('review_text');
            $table->string('photo_url', 500)->nullable()->default('NULL');
            $table->integer('is_featured')->default('0');
            $table->integer('is_approved')->default('0');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->index('is_featured', 'idx_rv_featured');
            $table->index('is_approved', 'idx_rv_approved');
            $table->foreign('booking_id', 'fk_rv_booking')->references('id')->on('bookings')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('event_type_id', 'fk_rv_event_type')->references('id')->on('event_types')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
