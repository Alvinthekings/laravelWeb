<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('answers')) {
      Schema::create('answers', function (Blueprint $table) {
        $table->bigIncrements('answer_id');
        $table->unsignedBigInteger('response_id');
        $table->unsignedBigInteger('question_id');
        $table->unsignedBigInteger('choice_id')->nullable();
        $table->text('answer_text')->nullable();

        $table->foreign('response_id')
          ->references('response_id')->on('responses')
          ->onDelete('cascade');

        $table->foreign('question_id')
          ->references('question_id')->on('questions')
          ->onDelete('cascade');

        $table->foreign('choice_id')
          ->references('choice_id')->on('choices')
          ->onDelete('set null');

        $table->index(['response_id', 'question_id', 'choice_id']);
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('answers');
  }
};
