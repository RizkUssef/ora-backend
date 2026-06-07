<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('inquiry_id')->nullable()->default('NULL');
            $table->unsignedBigInteger('package_id')->nullable()->default('NULL');
            $table->unsignedBigInteger('event_type_id');
            $table->string('client_name', 150);
            $table->string('client_email', 200)->nullable()->default('NULL');
            $table->string('client_phone', 30);
            $table->string('event_date');
            $table->string('start_time')->nullable()->default('NULL');
            $table->string('end_time')->nullable()->default('NULL');
            $table->integer('guest_count')->nullable()->default('NULL');
            $table->decimal('total_price', 12, 2)->default('0');
            $table->decimal('deposit_amount', 12, 2)->default('0');
            $table->timestamp('deposit_paid_at')->nullable()->default('NULL');
            $table->string('status')->default('PENDING');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->timestamp('updated_at')->default('CURRENT_TIMESTAMP');
            $table->string('uq_bookings_date')->nullable();
            $table->index('status', 'idx_bk_status');
            $table->foreign('inquiry_id', 'fk_bk_inquiry')->references('id')->on('inquiries')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('package_id', 'fk_bk_package')->references('id')->on('packages')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('event_type_id', 'fk_bk_event_type')->references('id')->on('event_types')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
