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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 50)->unique();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();

            $table->decimal('amount', 12, 2)->default(0.00);
            $table->decimal('cash_tendered', 12, 2)->nullable();
            $table->decimal('cash_change', 12, 2)->nullable();

            $table->enum('payment_method', ['cash', 'transfer', 'qris'])->default('cash');
            $table->dateTime('payment_date');
            $table->string('reference_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indeks performa untuk pelacakan transaksi keuangan
            $table->index(['rental_id', 'payment_date'], 'idx_payments_rental');
            $table->index('payment_date', 'idx_payments_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
