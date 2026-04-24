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
        Schema::create('gas_models', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "6kg", "12.5kg"
            $table->string('brand')->nullable(); // e.g., "Oryx", "Total"
            $table->decimal('weight', 8, 2)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gas_models');
    }
};
