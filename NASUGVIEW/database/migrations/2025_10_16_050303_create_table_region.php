<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_region', function (Blueprint $table) {
            $table->id('region_id');
            $table->string('region_name', 50);
            $table->string('region_description', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_region');
    }
};
