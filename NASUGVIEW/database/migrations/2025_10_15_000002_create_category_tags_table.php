<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_tags', function (Blueprint $table) {
            $table->bigIncrements('category_tag_id');
            $table->string('category', 50);
            $table->string('tag', 100);
            $table->text('negative_tags')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_tags');
    }
};
