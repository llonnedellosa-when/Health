<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');
            $table->date('vaccination_date');
            $table->time('vaccination_time')->nullable();
            $table->string('vaccine_type');
            $table->string('vaccine_name')->nullable();
            $table->integer('dose_number')->default(1);
            $table->integer('total_doses')->nullable();
            $table->date('next_dose_date')->nullable();
            $table->string('status')->default('scheduled');
            $table->string('healthcare_provider')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};