<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('responses')) {
      Schema::create('responses', function (Blueprint $table) {
        $table->bigIncrements('response_id');
        $table->unsignedBigInteger('form_id');
        $table->unsignedBigInteger('signup_id')->nullable();
        $table->timestamp('submitted_at')->useCurrent();

        $table->foreign('form_id')
          ->references('form_id')->on('forms')
          ->onDelete('cascade');

        $table->foreign('signup_id')
          ->references('signup_id')->on('signup') // ← palitan sa 'signups' kung plural ang table mo
          ->onDelete('set null');

        $table->index(['form_id', 'signup_id']);
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('responses');
  }
};
