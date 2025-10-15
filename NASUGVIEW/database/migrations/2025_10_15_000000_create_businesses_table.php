<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('image_url', 255);
            $table->text('address');
            $table->string('category', 50);
            $table->decimal('rating', 2, 1);
            $table->string('phone', 20)->nullable();
            $table->string('hours', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('user_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
