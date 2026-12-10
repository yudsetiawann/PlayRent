<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6LifecycleAndSyncTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-F6', 'name' => 'PS5 F6', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 3 Jam', 'console_type' => 'PS5', 'duration_hours' => 3,
            'price' => 45000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_start_effect_on_times_and_unit_status(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-F6-START',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 13:30:00',
            'planned_end_time' => '2026-12-09 16:30:00',
            'additional_hours' => 1,
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/start")
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $rental->status);
        $this->assertEquals('2026-12-09 13:30:00', $rental->start_time->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-12-09 14:00:00', $rental->started_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-12-09 16:30:00', $rental->planned_end_time->format('Y-m-d H:i:s'));
        $this->assertEquals(Unit::STATUS_IN_USE, $this->unit->fresh()->status);
    }

    public function test_extend_calculation_and_validation_edges(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-F6-EXT',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id, // 45000 / 3 = 15000 per jam
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Decimal (0.5), zero (0), negative (-1), huge (100)
        foreach ([0.5, 0, -1, 100] as $invalidHour) {
            $this->actingAs($this->kasir)
                ->post("/rentals/{$rental->id}/extend", ['additional_hours' => $invalidHour])
                ->assertSessionHasErrors('additional_hours');
        }

        // Valid extend 2 hours -> 2 * 15000 = 30000
        $this->actingAs($this->kasir)
            ->post("/rentals/{$rental->id}/extend", ['additional_hours' => 2])
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals(2, $rental->additional_hours);
        $this->assertEquals(30000.0, (float) $rental->additional_fee);
        $this->assertEquals(75000.0, (float) $rental->total_amount);
        $this->assertEquals('2026-12-09 19:00:00', $rental->planned_end_time->format('Y-m-d H:i:s'));
    }

    public function test_all_invalid_state_transitions_are_rejected(): void
    {
        $statuses = [
            Rental::STATUS_BOOKED,
            Rental::STATUS_IN_PROGRESS,
            Rental::STATUS_COMPLETED,
            Rental::STATUS_CANCELLED,
        ];

        $invalidMatrix = [
            Rental::STATUS_BOOKED => ['finish', 'extend'],
            Rental::STATUS_IN_PROGRESS => ['start'],
            Rental::STATUS_COMPLETED => ['start', 'finish', 'extend', 'cancel'],
            Rental::STATUS_CANCELLED => ['start', 'finish', 'extend', 'cancel'],
        ];

        foreach ($invalidMatrix as $status => $ops) {
            foreach ($ops as $op) {
                $rental = Rental::create([
                    'rental_code' => "TRX-INV-{$status}-{$op}",
                    'customer_id' => $this->customer->id,
                    'unit_id' => $this->unit->id,
                    'package_id' => $this->pkg->id,
                    'rental_type' => Rental::TYPE_BOOKING,
                    'start_time' => '2026-12-09 14:00:00',
                    'planned_end_time' => '2026-12-09 17:00:00',
                    'package_price' => 45000,
                    'total_amount' => 45000,
                    'status' => $status,
                    'payment_status' => Rental::PAYMENT_UNPAID,
                ]);

                $payload = match ($op) {
                    'extend' => ['additional_hours' => 1],
                    'cancel' => ['cancellation_reason' => 'Alasan uji transisi'],
                    default => [],
                };

                $res = $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/{$op}", $payload);
                $res->assertSessionHas('error');
                $this->assertEquals($status, $rental->fresh()->status, "Transisi {$status} -> {$op} harus ditolak");
            }
        }
    }

    public function test_double_click_idempotency_on_start_finish_cancel(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-DBL-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Double start
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/start")->assertSessionHas('success');
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/start")->assertSessionHas('error');

        // Advance time 2 hours past planned_end (19:00) -> penalty 2h * 20000 = 40000
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 19, 0, 0, 'Asia/Jakarta'));

        // Double finish
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish")->assertSessionHas('warning');
        $firstTotal = (float) $rental->fresh()->total_amount;
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish")->assertSessionHas('error');
        $this->assertEquals($firstTotal, (float) $rental->fresh()->total_amount, 'Klik ganda finish tidak boleh menggandakan denda');

        // Double cancel on another booked rental
        $rental2 = Rental::create([
            'rental_code' => 'TRX-DBL-02',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 20:00:00',
            'planned_end_time' => '2026-12-09 23:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$rental2->id}/cancel", ['cancellation_reason' => 'Batal pertama'])
            ->assertSessionHas('success');
        $this->actingAs($this->kasir)->post("/rentals/{$rental2->id}/cancel", ['cancellation_reason' => 'Batal kedua'])
            ->assertSessionHas('error');
        $this->assertEquals('Batal pertama', $rental2->fresh()->cancellation_reason);
    }

    public function test_cancel_rules_for_kasir_and_pelanggan(): void
    {
        // Kasir can cancel in_progress with reason, rejected without reason
        $inProg = Rental::create([
            'rental_code' => 'TRX-CAN-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // K5: Kasir ditolak (403) membatalkan in_progress; Admin validasi alasan wajib min 10 karakter
        $this->actingAs($this->kasir)->post("/rentals/{$inProg->id}/cancel", ['cancellation_reason' => ''])
            ->assertStatus(403);

        $admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->actingAs($admin)->post("/rentals/{$inProg->id}/cancel", ['cancellation_reason' => ''])
            ->assertSessionHasErrors('cancellation_reason');

        // Pelanggan CANNOT cancel their own in_progress rental
        $this->actingAs($this->pelanggan)->post("/pelanggan/riwayat-sewa/{$inProg->id}/batal", ['cancellation_reason' => 'Mau batal'])
            ->assertSessionHas('error');
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $inProg->fresh()->status);

        // K5: Kasir CANNOT cancel in_progress (403); Admin CAN cancel in_progress with >= 10 chars reason
        $this->actingAs($this->kasir)->post("/rentals/{$inProg->id}/cancel", ['cancellation_reason' => 'Mati lampu di outlet'])
            ->assertStatus(403);
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $inProg->fresh()->status);

        $admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->actingAs($admin)->post("/rentals/{$inProg->id}/cancel", ['cancellation_reason' => 'Mati lampu di outlet PlayRent'])
            ->assertSessionHas('success');
        $this->assertEquals(Rental::STATUS_CANCELLED, $inProg->fresh()->status);
    }

    public function test_unit_sync_when_two_bookings_exist_same_day_and_global_booked_status(): void
    {
        // 1. Booking jauh di jam 20:00 - 23:00 (saat ini jam 14:00 > 30 menit) -> status unit tetap available
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_immediately' => '0',
            'start_time' => '2026-12-09 20:00:00',
        ])->assertRedirect();

        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);

        // 2. Walk-in at 14:00-17:00 allowed -> unit becomes in_use
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_immediately' => '1',
        ])->assertRedirect();

        $walkIn = Rental::where('status', Rental::STATUS_IN_PROGRESS)->firstOrFail();
        $this->assertEquals(Unit::STATUS_IN_USE, $this->unit->fresh()->status);

        // 3. Finish walk-in at 17:00 while 20:00 booking still exists -> unit returns to available
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 17, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$walkIn->id}/finish")->assertSessionHas('success');

        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);
    }
}
