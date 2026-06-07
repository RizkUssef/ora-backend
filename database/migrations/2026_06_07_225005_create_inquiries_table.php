<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inquiries', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('package_id')->nullable()->default('NULL');
            $table->unsignedBigInteger('event_type_id')->nullable()->default('NULL');
            $table->string('full_name', 150);
            $table->string('email', 200)->nullable()->default('NULL');
            $table->string('phone', 30);
            $table->string('event_date')->nullable()->default('NULL');
            $table->integer('guest_count')->nullable()->default('NULL');
            $table->text('message')->nullable();
            $table->string('status')->default('NEW');
            $table->string('source')->default('WEBSITE');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->timestamp('updated_at')->default('CURRENT_TIMESTAMP');
            $table->index('status', 'idx_inq_status');
            $table->index('event_date', 'idx_inq_date');
            $table->foreign('package_id', 'fk_inq_package')->references('id')->on('packages')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('event_type_id', 'fk_inq_event_type')->references('id')->on('event_types')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inquiries');
    }
};
