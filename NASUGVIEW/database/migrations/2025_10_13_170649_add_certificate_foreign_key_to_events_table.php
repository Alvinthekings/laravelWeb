<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Add foreign key constraint for certificate_id
            $table->foreign('certificate_id')->references('certificate_id')->on('certificate')->onDelete('cascade');
            
            // Add foreign key constraint for signup_id
            $table->foreign('signup_id')->references('signup_id')->on('signup')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Drop the foreign key constraints
            $table->dropForeign(['certificate_id']);
            $table->dropForeign(['signup_id']);
        });
    }
};
