<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('event_images', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->string('url', 500);
            $table->string('alt_text', 300)->nullable()->default('NULL');
            $table->integer('sort_order')->default('0');
            $table->foreign('event_id', 'fk_ei_event')->references('id')->on('events')->onDelete('cascade')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_images');
    }
};
