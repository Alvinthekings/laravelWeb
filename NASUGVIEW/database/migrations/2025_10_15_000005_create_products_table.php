<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('product_id');
            $table->integer('business_id');
            $table->string('name', 255);
            $table->decimal('price', 10, 2);
            $table->string('category', 100);
            $table->string('image', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->longText('media')->nullable();
            $table->string('reviews', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
