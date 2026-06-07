<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {

            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150);
            $table->text('description')->nullable();
            $table->decimal('price_from', 10, 2)->default('0');
            $table->decimal('price_to', 10, 2)->default('0');
            $table->string('currency', 10)->default('EGP');
            $table->integer('duration_hours')->default('6');
            $table->integer('capacity_min')->default('0');
            $table->integer('capacity_max')->default('0');
            $table->integer('is_featured')->default('0');
            $table->integer('is_active')->default('1');
            $table->integer('sort_order')->default('0');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->timestamp('updated_at')->default('CURRENT_TIMESTAMP');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('packages');
    }
};
