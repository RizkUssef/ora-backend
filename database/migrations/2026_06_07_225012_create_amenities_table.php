<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('amenities', function (Blueprint $table) {

            $table->id();
            $table->string('name', 150);
            $table->string('icon', 100)->nullable()->default('NULL');
            $table->string('description', 300)->nullable()->default('NULL');
            $table->integer('is_active')->default('1');
            $table->integer('sort_order')->default('0');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('amenities');
    }
};
