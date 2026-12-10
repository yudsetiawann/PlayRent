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

class Fix6TariffSnapshotTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;
        $this->unit = Unit::create(['code' => 'PS5-FIX6', 'name' => 'PS5 Fix6', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_changing_package_price_and_penalty_does_not_affect_running_rental(): void
    {
        // Buat walk-in saat harga=30.000 (15.000/jam) dan denda=20.000/jam
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_immediately' => '1',
        ])->assertRedirect();

        $rental = Rental::latest('id')->firstOrFail();

        // Admin mengubah tarif paket menjadi 60.000 (30.000/jam) & denda 50.000/jam
        $this->pkg->update([
            'price' => 60000,
            'duration_hours' => 1,
            'hourly_overdue_penalty' => 50000,
        ]);

        // Extend +1 jam harus memakai tarif lama (15.000), bukan 60.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/extend", ['additional_hours' => 1])
            ->assertSessionHas('success');
        $this->assertEquals(15000.0, (float) $rental->fresh()->additional_fee);

        // Finish telat 30 menit (setelah 17:00) harus memakai denda lama (20.000), bukan 50.000
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 17, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish");

        $rental->refresh();
        $this->assertEquals(20000.0, (float) $rental->penalty_fee);
        $this->assertEquals(65000.0, (float) $rental->total_amount);
    }
}
