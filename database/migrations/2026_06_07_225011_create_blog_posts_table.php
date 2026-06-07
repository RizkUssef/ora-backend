<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('blog_posts', function (Blueprint $table) {

            $table->id();
            $table->string('title', 300);
            $table->string('slug', 300);
            $table->string('excerpt', 500)->nullable()->default('NULL');
            $table->text('body');
            $table->string('cover_image', 500)->nullable()->default('NULL');
            $table->unsignedBigInteger('author_id')->nullable()->default('NULL');
            $table->string('status')->default('DRAFT');
            $table->timestamp('published_at')->nullable()->default('NULL');
            $table->timestamp('created_at')->default('CURRENT_TIMESTAMP');
            $table->timestamp('updated_at')->default('CURRENT_TIMESTAMP');
            $table->index('status', 'idx_bp_status');
            $table->index('published_at', 'idx_bp_published_at');
            $table->foreign('author_id', 'fk_bp_author')->references('id')->on('team_members')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('blog_posts');
    }
};
