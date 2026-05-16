<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the incidents table for reporting women safety incidents.
     */
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('category', [
                'harassment',
                'stalking',
                'assault',
                'unsafe_area',
                'suspicious_activity',
                'other'
            ]);
            $table->string('location');
            $table->dateTime('incident_datetime');
            $table->string('image')->nullable(); // Optional image upload
            $table->enum('status', ['pending', 'under_review', 'resolved', 'dismissed'])->default('pending');
            $table->boolean('is_anonymous')->default(false); // Anonymous reporting option
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
