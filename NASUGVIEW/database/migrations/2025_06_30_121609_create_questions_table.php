<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('questions')) {
      Schema::create('questions', function (Blueprint $table) {
        $table->bigIncrements('question_id');
        $table->unsignedBigInteger('form_id');
        $table->text('question_text');
        $table->enum('question_type', ['text', 'multiple_choice']);
        $table->integer('position')->default(0);

        $table->foreign('form_id')
          ->references('form_id')->on('forms')
          ->onDelete('cascade');

        $table->index(['form_id', 'position']);
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('questions');
  }
};
