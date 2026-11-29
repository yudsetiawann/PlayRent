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
        Schema::create('rental_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('console_type', ['PS3', 'PS4', 'PS5', 'all'])->default('all');
            $table->unsignedSmallInteger('duration_hours')->default(1);
            $table->decimal('price', 12, 2)->default(0.00);
            $table->decimal('hourly_overdue_penalty', 12, 2)->default(0.00);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Indeks untuk mempercepat pencarian paket aktif berdasarkan jenis konsol
            $table->index(['is_active', 'console_type'], 'idx_packages_active_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_packages');
    }
};
