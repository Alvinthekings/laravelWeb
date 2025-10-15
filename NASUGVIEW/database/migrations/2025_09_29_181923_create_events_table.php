<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->bigIncrements('event_id');            // PK
            $table->unsignedBigInteger('signup_id');      // FK to signup (if applicable)
            $table->unsignedBigInteger('certificate_id');  // Added the certificate_id as FK

            $table->string('title');
            $table->string('category', 150)->nullable();
            $table->enum('mode', ['On-site', 'Online', 'Hybrid'])->default('On-site');
            $table->string('venue', 255)->nullable();
            $table->string('meeting_link', 255)->nullable();  // <-- include & nullable

            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->string('resource_speaker', 255)->nullable();
            $table->string('target_audience', 255)->nullable();
            $table->decimal('budget', 12, 2)->nullable();
            $table->string('funding_source', 150)->nullable();
            $table->text('description')->nullable();

            $table->string('event_code', 255)->nullable();

            // Add the status column
            $table->enum('status', ['Implementation', 'Ongoing', 'Implemented'])->default('Implementation');  // Default to 'Implementation'

            $table->timestamps();

            // indexes
            $table->index('signup_id', 'events_signup_id_idx');
            $table->index('start_at');
            $table->index('end_at');
            $table->index('mode');

            // Add foreign key constraint for certificate_id (will be added later due to migration order)
            // $table->foreign('certificate_id')->references('certificate_id')->on('certificate')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
