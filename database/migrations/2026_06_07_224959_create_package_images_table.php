<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('package_images', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->string('url', 500);
            $table->integer('sort_order')->default('0');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->foreign('package_id', 'fk_pi_package')->references('id')->on('packages')->onDelete('cascade')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('package_images');
    }
};
