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
            $table->dateTime('started_at')->nullable()->after('start_time');
        });

        // Backfill aman untuk transaksi yang sudah berjalan atau selesai
        DB::table('rentals')
            ->whereIn('status', ['in_progress', 'completed'])
            ->whereNull('started_at')
            ->update(['started_at' => DB::raw('start_time')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('started_at');
        });
    }
};
