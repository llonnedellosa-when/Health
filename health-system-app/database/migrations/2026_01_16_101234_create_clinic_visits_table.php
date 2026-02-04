<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');
            $table->date('visit_date');
            $table->time('visit_time');
            $table->enum('visit_type', ['consultation', 'follow_up', 'emergency', 'checkup']);
            $table->text('symptoms');
            $table->text('diagnosis')->nullable();
            $table->text('prescription')->nullable();
            $table->decimal('blood_pressure', 5, 2)->nullable();
            $table->decimal('temperature', 4, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_visits');
    }
};