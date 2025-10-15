<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasTable('certificate')) {
      Schema::create('certificate', function (Blueprint $table) {
        $table->bigIncrements('certificate_id');
        $table->unsignedBigInteger('signup_id')->nullable();

        $table->string('title_main', 60)->default('CERTIFICATE');
        $table->string('title_sub', 80)->nullable()->default('OF PARTICIPATION');
        $table->string('presented', 200)->nullable()->default('This certificate is awarded to');
        $table->date('issue_date')->nullable();

        $table->string('color', 20)->default('#000000');
        $table->string('gold', 20)->default('#d4af37');
        $table->string('border', 10)->default('double'); // if you really want ENUM, keep original enum
        $table->string('font', 24)->default('f-georgia');

        // Large blobs/JSON-ish strings (keep as longText if you store data URIs or JSON)
        $table->longText('logo_left')->nullable();
        $table->longText('logo_right')->nullable();
        $table->longText('sig1_img')->nullable();
        $table->string('sig1_name', 160)->nullable();
        $table->string('sig1_title', 180)->nullable();
        $table->longText('sig2_img')->nullable();
        $table->string('sig2_name', 160)->nullable();
        $table->string('sig2_title', 180)->nullable();

        $table->string('pdf_path', 512)->nullable();

        $table->timestamps();

        // FK to signup table
        $table->foreign('signup_id')
          ->references('signup_id')->on('signup')
          ->nullOnDelete(); // since nullable
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('certificate');
  }
};
