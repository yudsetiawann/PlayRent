<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->unsignedSmallInteger('package_duration_hours')->nullable()->after('package_price');
            $table->decimal('hourly_overdue_penalty', 12, 2)->nullable()->after('package_duration_hours');
        });

        // Backfill aman dari data paket saat ini untuk transaksi lama
        $packages = DB::table('rental_packages')->select('id', 'duration_hours', 'hourly_overdue_penalty')->get();
        foreach ($packages as $pkg) {
            DB::table('rentals')
                ->where('package_id', $pkg->id)
                ->whereNull('package_duration_hours')
                ->update([
                    'package_duration_hours' => $pkg->duration_hours,
                    'hourly_overdue_penalty' => $pkg->hourly_overdue_penalty,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['package_duration_hours', 'hourly_overdue_penalty']);
        });
    }
};
