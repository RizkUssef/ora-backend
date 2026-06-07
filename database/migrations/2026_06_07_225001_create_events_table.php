<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('package_id')->nullable()->default('NULL');
            $table->unsignedBigInteger('event_type_id');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('event_date');
            $table->string('start_time')->nullable()->default('NULL');
            $table->string('end_time')->nullable()->default('NULL');
            $table->integer('guest_count')->nullable()->default('NULL');
            $table->string('status')->default('UPCOMING');
            $table->integer('is_featured')->default('0');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->timestamp('updated_at')->default('CURRENT_TIMESTAMP');
            $table->index('event_date', 'idx_events_date');
            $table->index('status', 'idx_events_status');
            $table->foreign('package_id', 'fk_ev_package')->references('id')->on('packages')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('event_type_id', 'fk_ev_event_type')->references('id')->on('event_types')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
};
