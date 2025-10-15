<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_comments', function (Blueprint $table) {
            $table->bigIncrements('review_comment_id');
            $table->unsignedBigInteger('review_id');
            $table->string('username', 255);
            $table->text('comment');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('review_id')->references('review_id')->on('reviews')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_comments');
    }
};
