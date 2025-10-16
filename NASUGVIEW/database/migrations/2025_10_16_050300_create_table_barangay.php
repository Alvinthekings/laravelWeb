<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_barangay', function (Blueprint $table) {
            $table->id('barangay_id');
            $table->unsignedBigInteger('municipality_id');
            $table->string('barangay_name', 100);
            // Add indexes/foreign keys as needed
            // $table->foreign('municipality_id')->references('id')->on('table_municipality');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_barangay');
    }
};
