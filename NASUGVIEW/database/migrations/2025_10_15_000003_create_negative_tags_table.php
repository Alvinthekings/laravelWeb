<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negative_tags', function (Blueprint $table) {
            $table->bigIncrements('negative_tag_id');
            $table->string('category', 255);
            $table->string('tag', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negative_tags');
    }
};
