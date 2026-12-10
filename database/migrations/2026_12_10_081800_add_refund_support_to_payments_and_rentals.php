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
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('type', ['payment', 'refund'])->default('payment')->after('payment_code');
            $table->text('refund_reason')->nullable()->after('notes');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->enum('payment_status', ['unpaid', 'partially_paid', 'paid', 'refunded'])
                ->default('unpaid')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['type', 'refund_reason']);
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->enum('payment_status', ['unpaid', 'partially_paid', 'paid'])
                ->default('unpaid')
                ->change();
        });
    }
};
