<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up()
	{
		Schema::create('registrations', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('event_id');
			$table->string('email');
			$table->string('complete_name');
			$table->string('invited_by');
			$table->string('sex');
			$table->integer('age');
			$table->string('social_classification');
			$table->boolean('is_ofw')->default(false);
			$table->string('residence');
			$table->string('business_name')->nullable();
			$table->string('business_address')->nullable();
			$table->string('position');
			$table->string('position_other')->nullable();
			$table->string('contact_number');
			$table->text('ecommerce')->nullable(); // Store as JSON
			$table->string('ecommerce_other')->nullable();
			$table->text('question')->nullable();
			$table->timestamps();
			$table->foreign('event_id')->references('event_id')->on('events')->onDelete('cascade');
		});
	}

	public function down()
	{
		Schema::dropIfExists('registrations');
	}
};
