<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('item_name');
            $table->string('brand')->nullable();
            $table->enum('category', ['medicine', 'vaccine', 'supplies', 'equipment']);
            $table->integer('current_stock');
            $table->integer('minimum_stock');
            $table->string('unit');
            $table->decimal('unit_price', 10, 2);
            $table->date('expiry_date')->nullable();
            $table->string('storage_location')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};