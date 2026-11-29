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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('rental_packages')->restrictOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('rental_type', ['walk_in', 'booking'])->default('walk_in');
            $table->dateTime('start_time');
            $table->dateTime('planned_end_time');
            $table->dateTime('actual_end_time')->nullable();

            $table->decimal('package_price', 12, 2)->default(0.00);
            $table->unsignedSmallInteger('additional_hours')->default(0);
            $table->decimal('additional_fee', 12, 2)->default(0.00);
            $table->unsignedInteger('overdue_minutes')->default(0);
            $table->decimal('penalty_fee', 12, 2)->default(0.00);
            $table->decimal('discount', 12, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);

            $table->enum('status', ['booked', 'in_progress', 'completed', 'cancelled'])->default('booked');
            $table->enum('payment_status', ['unpaid', 'partially_paid', 'paid'])->default('unpaid');

            $table->text('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indeks performa untuk query pencarian dan validasi bentrok jadwal
            $table->index(['unit_id', 'status', 'start_time', 'planned_end_time'], 'idx_rentals_schedule_conflict');
            $table->index(['customer_id', 'status'], 'idx_rentals_customer');
            $table->index(['status', 'payment_status'], 'idx_rentals_status_payment');
            $table->index('start_time', 'idx_rentals_start_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
