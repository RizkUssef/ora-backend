<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('package_features', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->string('feature', 200);
            $table->integer('is_included')->default('1');
            $table->integer('sort_order')->default('0');
            $table->foreign('package_id', 'fk_pf_package')->references('id')->on('packages')->onDelete('cascade')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('package_features');
    }
};
