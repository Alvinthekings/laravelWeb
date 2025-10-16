<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_province', function (Blueprint $table) {
            $table->id('province_id');
            $table->unsignedBigInteger('region_id');
            $table->string('province_name', 100);
            // $table->foreign('region_id')->references('region_id')->on('table_region');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_province');
    }
};
