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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->enum('type', ['PS3', 'PS4', 'PS5']);
            $table->string('serial_number', 100)->nullable();
            $table->enum('status', ['available', 'in_use', 'booked', 'maintenance'])->default('available');
            $table->string('photo', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            // Indeks komposit untuk optimasi query pencarian dan ketersediaan unit
            $table->index(['type', 'status'], 'idx_units_type_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
