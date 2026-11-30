<?php

namespace Tests\Feature\Rental;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\RentalPackageSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalOperationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleSeeder::class,
            UnitSeeder::class,
            RentalPackageSeeder::class,
            CustomerSeeder::class,
            RentalSeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_cashier_can_start_booked_rental(): void
    {
        $bookedRental = Rental::where('status', Rental::STATUS_BOOKED)->first();
        $unit = $bookedRental->unit;

        $response = $this->actingAs($this->kasir)->post(route('rentals.start', $bookedRental));
        $response->assertRedirect(route('rentals.show', $bookedRental));
        $response->assertSessionHas('success');

        $bookedRental->refresh();
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $bookedRental->status);

        $unit->refresh();
        $this->assertEquals(Unit::STATUS_IN_USE, $unit->status);
    }

    public function test_starting_non_booked_rental_fails(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();

        $response = $this->actingAs($this->kasir)->post(route('rentals.start', $activeRental));
        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('error');
    }

    public function test_starting_rental_on_unit_in_maintenance_fails(): void
    {
        $bookedRental = Rental::where('status', Rental::STATUS_BOOKED)->first();
        $bookedRental->unit->update(['status' => Unit::STATUS_MAINTENANCE]);

        $response = $this->actingAs($this->kasir)->post(route('rentals.start', $bookedRental));
        $response->assertRedirect(route('rentals.show', $bookedRental));
        $response->assertSessionHas('error');
    }

    public function test_cashier_can_finish_active_rental_on_time_without_penalty(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();
        $unit = $activeRental->unit;

        // Atur waktu rencana selesai masih di masa depan (belum telat)
        $activeRental->update([
            'planned_end_time' => now()->addHour(),
        ]);

        $response = $this->actingAs($this->kasir)->post(route('rentals.finish', $activeRental));
        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('success');

        $activeRental->refresh();
        $this->assertEquals(Rental::STATUS_COMPLETED, $activeRental->status);
        $this->assertNotNull($activeRental->actual_end_time);
        $this->assertEquals(0, $activeRental->overdue_minutes);
        $this->assertEquals(0, $activeRental->penalty_fee);

        $unit->refresh();
        $this->assertEquals(Unit::STATUS_AVAILABLE, $unit->status);
    }

    public function test_finishing_late_automatically_calculates_overdue_penalty(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();
        $penaltyRate = (float) $activeRental->package->hourly_overdue_penalty;

        // Simulasikan rencana selesai adalah 75 menit yang lalu (melebihi toleransi 10 menit)
        // 75 menit telat = ceil(75/60) = 2 jam denda
        $plannedEndInPast = now()->subMinutes(75);
        $activeRental->update([
            'planned_end_time' => $plannedEndInPast,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('rentals.finish', $activeRental));
        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('warning');

        $activeRental->refresh();
        $this->assertEquals(Rental::STATUS_COMPLETED, $activeRental->status);
        $this->assertGreaterThanOrEqual(74, $activeRental->overdue_minutes);
        $this->assertEquals(2 * $penaltyRate, (float) $activeRental->penalty_fee);
        $this->assertEquals(
            $activeRental->package_price + (2 * $penaltyRate) - $activeRental->discount,
            (float) $activeRental->total_amount
        );
    }

    public function test_finishing_non_active_rental_fails(): void
    {
        $bookedRental = Rental::where('status', Rental::STATUS_BOOKED)->first();

        $response = $this->actingAs($this->kasir)->post(route('rentals.finish', $bookedRental));
        $response->assertRedirect(route('rentals.show', $bookedRental));
        $response->assertSessionHas('error');
    }

    public function test_cashier_can_extend_active_rental(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();
        $initialPlannedEnd = $activeRental->planned_end_time;
        $initialFee = (float) $activeRental->additional_fee;

        $response = $this->actingAs($this->kasir)->post(route('rentals.extend', $activeRental), [
            'additional_hours' => 2,
        ]);

        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('success');

        $activeRental->refresh();
        $this->assertEquals(2, $activeRental->additional_hours);
        $this->assertGreaterThan($initialFee, (float) $activeRental->additional_fee);
        $this->assertEquals($initialPlannedEnd->addHours(2)->format('Y-m-d H:i'), $activeRental->planned_end_time->format('Y-m-d H:i'));
    }

    public function test_extending_active_rental_fails_if_schedule_collides_with_next_booking(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();
        $unit = $activeRental->unit;
        $customer = Customer::skip(1)->first() ?? Customer::first();
        $package = RentalPackage::first();

        // Buat booking berikutnya pada unit ini 1 jam setelah jadwal rencana aktif selesai
        $nextStart = (clone $activeRental->planned_end_time)->addHour();
        $nextEnd = (clone $nextStart)->addHours(2);

        Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->kasir->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $nextStart,
            'planned_end_time' => $nextEnd,
            'package_price' => $package->price,
            'total_amount' => $package->price,
            'status' => Rental::STATUS_BOOKED,
        ]);

        // Coba perpanjang sewa aktif sebanyak 3 jam (akan melewati nextStart dan menabrak booking)
        $response = $this->actingAs($this->kasir)->post(route('rentals.extend', $activeRental), [
            'additional_hours' => 3,
        ]);

        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('error');
    }

    public function test_cashier_can_cancel_rental_with_valid_reason(): void
    {
        $bookedRental = Rental::where('status', Rental::STATUS_BOOKED)->first();
        $unit = $bookedRental->unit;

        $response = $this->actingAs($this->kasir)->post(route('rentals.cancel', $bookedRental), [
            'cancellation_reason' => 'Pelanggan membatalkan sewa karena ada keperluan mendadak.',
        ]);

        $response->assertRedirect(route('rentals.show', $bookedRental));
        $response->assertSessionHas('success');

        $bookedRental->refresh();
        $this->assertEquals(Rental::STATUS_CANCELLED, $bookedRental->status);
        $this->assertEquals('Pelanggan membatalkan sewa karena ada keperluan mendadak.', $bookedRental->cancellation_reason);

        $unit->refresh();
        $this->assertEquals(Unit::STATUS_AVAILABLE, $unit->status);
    }

    public function test_cannot_cancel_completed_rental(): void
    {
        $completedRental = Rental::where('status', Rental::STATUS_COMPLETED)->first();

        $response = $this->actingAs($this->kasir)->post(route('rentals.cancel', $completedRental), [
            'cancellation_reason' => 'Mencoba membatalkan transaksi yang sudah selesai.',
        ]);

        $response->assertRedirect(route('rentals.show', $completedRental));
        $response->assertSessionHas('error');
    }

    public function test_customer_role_is_blocked_from_operational_actions(): void
    {
        $rental = Rental::first();

        $response = $this->actingAs($this->pelanggan)->post(route('rentals.start', $rental));
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post(route('rentals.finish', $rental));
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post(route('rentals.extend', $rental), [
            'additional_hours' => 1,
        ]);
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post(route('rentals.cancel', $rental), [
            'cancellation_reason' => 'Pelanggan tidak berhak membatalkan via rute kasir',
        ]);
        $response->assertStatus(403);
    }
}
