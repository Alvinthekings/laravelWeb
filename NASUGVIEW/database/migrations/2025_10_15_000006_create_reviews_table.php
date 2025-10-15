<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->bigIncrements('review_id');
            $table->string('username', 50)->nullable();
            $table->string('business_name', 100)->nullable();
            $table->integer('excellent_rating')->nullable();
            $table->integer('service_rating')->nullable();
            $table->text('comment')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->text('tags')->nullable();
            $table->integer('like_count')->default(0);
            $table->integer('comment_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
