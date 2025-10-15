<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('user_id');
            $table->string('email', 250);
            $table->string('username', 300);
            $table->string('password', 300);
            $table->string('role', 250);
            $table->string('business_permit', 255)->nullable();
            $table->string('mayors_permit', 255)->nullable();
            $table->string('cover', 250);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
