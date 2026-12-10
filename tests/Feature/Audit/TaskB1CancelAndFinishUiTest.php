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

class TaskB1CancelAndFinishUiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-B1', 'name' => 'PS5 B1', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 2 Jam', 'console_type' => 'PS5', 'duration_hours' => 2,
            'price' => 30000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_k5_cancel_role_x_status_matrix(): void
    {
        // 1. Kasir CANNOT cancel in_progress (403) & UI hides cancel button, shows finish warning (K6)
        $inProg = Rental::create([
            'rental_code' => 'TRX-B1-INP',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-10 14:00:00',
            'started_at' => '2026-12-10 14:00:00',
            'planned_end_time' => '2026-12-10 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unit->update(['status' => Unit::STATUS_IN_USE]);

        $this->actingAs($this->kasir)->get("/rentals/{$inProg->id}")
            ->assertStatus(200)
            ->assertDontSee('Batalkan Sesi')
            ->assertSee('Tagihan tetap sesuai paket', false);

        $this->actingAs($this->kasir)->post("/rentals/{$inProg->id}/cancel", [
            'cancellation_reason' => 'Kasir coba batalkan sesi berjalan',
        ])->assertStatus(403);
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $inProg->fresh()->status);

        // 2. Admin CAN see cancel button on in_progress, but reason < 10 chars is rejected
        $this->actingAs($this->admin)->get("/rentals/{$inProg->id}")
            ->assertStatus(200)
            ->assertSee('Batalkan Sesi');

        $this->actingAs($this->admin)->post("/rentals/{$inProg->id}/cancel", [
            'cancellation_reason' => 'Pendek',
        ])->assertSessionHasErrors('cancellation_reason');

        // 3. Admin CAN cancel in_progress with reason >= 10 chars; unit synced to available; actual_end_time recorded; no penalty
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 25, 0, 'Asia/Jakarta'));
        $this->actingAs($this->admin)->post("/rentals/{$inProg->id}/cancel", [
            'cancellation_reason' => 'Konsol mengalami kendala listrik di outlet',
        ])->assertSessionHas('success');

        $inProg->refresh();
        $this->assertEquals(Rental::STATUS_CANCELLED, $inProg->status);
        $this->assertEquals('2026-12-10 14:25:00', $inProg->actual_end_time->format('Y-m-d H:i:s'));
        $this->assertEquals(0.0, (float) $inProg->penalty_fee);
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);

        // 4. Double click cancel by admin -> rejected
        $this->actingAs($this->admin)->post("/rentals/{$inProg->id}/cancel", [
            'cancellation_reason' => 'Klik kedua pembatalan admin',
        ])->assertSessionHas('error');

        // 5. Kasir CAN cancel booked with >= 5 chars
        $booked = Rental::create([
            'rental_code' => 'TRX-B1-BKD',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 18:00:00',
            'planned_end_time' => '2026-12-10 20:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$booked->id}/cancel", [
            'cancellation_reason' => 'Batal main',
        ])->assertSessionHas('success');
        $this->assertEquals(Rental::STATUS_CANCELLED, $booked->fresh()->status);
    }
}
