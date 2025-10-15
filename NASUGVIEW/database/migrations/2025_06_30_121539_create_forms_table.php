<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('forms')) {
      Schema::create('forms', function (Blueprint $table) {
        $table->bigIncrements('form_id');
        $table->string('title');
        $table->text('description')->nullable();
        $table->timestamps();
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('forms');
  }
};
