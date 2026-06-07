<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('faqs', function (Blueprint $table) {

            $table->id();
            $table->string('question', 500);
            $table->text('answer');
            $table->string('category', 100)->nullable()->default('NULL');
            $table->integer('sort_order')->default('0');
            $table->integer('is_active')->default('1');
            $table->index('category', 'idx_faq_category');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('faqs');
    }
};
