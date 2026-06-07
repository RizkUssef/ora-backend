<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gallery_items', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('url', 500);
            $table->string('thumbnail_url', 500)->nullable()->default('NULL');
            $table->string('type')->default('PHOTO');
            $table->string('caption', 300)->nullable()->default('NULL');
            $table->string('event_date')->nullable()->default('NULL');
            $table->integer('is_featured')->default('0');
            $table->integer('sort_order')->default('0');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->index('is_featured', 'idx_gi_featured');
            $table->foreign('category_id', 'fk_gi_category')->references('id')->on('gallery_categories')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gallery_items');
    }
};
