<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_municipality', function (Blueprint $table) {
            $table->id('municipality_id');
            $table->unsignedBigInteger('province_id')->nullable();
            $table->string('municipality_name', 100)->nullable();
            // $table->foreign('province_id')->references('province_id')->on('table_province');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_municipality');
    }
};
