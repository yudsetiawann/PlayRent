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

class WalkInRentalTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/rentals');
        $response->assertRedirect('/login');
    }

    public function test_customer_is_blocked_from_internal_rental_routes(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/rentals');
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->get('/rentals/create');
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post('/rentals', []);
        $response->assertStatus(403);
    }

    public function test_cashier_and_admin_can_view_rentals_list_and_details(): void
    {
        $response = $this->actingAs($this->kasir)->get('/rentals');
        $response->assertStatus(200);
        $response->assertSee('Transaksi Rental PlayStation');

        $rental = Rental::first();
        $detailResponse = $this->actingAs($this->kasir)->get(route('rentals.show', $rental));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($rental->rental_code);

        // Admin
        $responseAdmin = $this->actingAs($this->admin)->get('/rentals');
        $responseAdmin->assertStatus(200);
    }

    public function test_cashier_can_create_walkin_rental_starting_immediately(): void
    {
        // Cari unit PS3 yang statusnya available
        $unit = Unit::where('type', 'PS3')->where('status', Unit::STATUS_AVAILABLE)->first();
        $package = RentalPackage::where('console_type', 'PS3')->first();
        $customer = Customer::first();

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'start_immediately' => '1',
            'discount' => 5000,
            'notes' => 'Sewa walk-in PS3 langsung main',
        ]);

        $newRental = Rental::where('notes', 'Sewa walk-in PS3 langsung main')->first();
        $this->assertNotNull($newRental);
        $response->assertRedirect(route('rentals.show', $newRental));

        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $newRental->status);
        $this->assertEquals(Rental::TYPE_WALK_IN, $newRental->rental_type);
        $this->assertEquals($package->price - 5000, $newRental->total_amount);

        // Verifikasi sinkronisasi otomatis status unit menjadi in_use
        $unit->refresh();
        $this->assertEquals(Unit::STATUS_IN_USE, $unit->status);
    }

    public function test_cashier_can_create_scheduled_walkin_rental(): void
    {
        // Cari unit PS4 yang statusnya available
        $unit = Unit::where('type', 'PS4')->where('status', Unit::STATUS_AVAILABLE)->first();
        $package = RentalPackage::where('console_type', 'PS4')->first();
        $customer = Customer::first();

        $futureStartTime = now()->addDays(2)->setTime(15, 0);

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'start_immediately' => '0',
            'start_time' => $futureStartTime->format('Y-m-d H:i:s'),
            'discount' => 0,
            'notes' => 'Booking untuk lusa sore',
        ]);

        $newRental = Rental::where('notes', 'Booking untuk lusa sore')->first();
        $this->assertNotNull($newRental);
        $response->assertRedirect(route('rentals.show', $newRental));

        $this->assertEquals(Rental::STATUS_BOOKED, $newRental->status);

        // Verifikasi status unit tetap available karena jadwal booking lusa (> 30 menit ke depan)
        $unit->refresh();
        $this->assertEquals(Unit::STATUS_AVAILABLE, $unit->status);
    }

    public function test_schedule_collision_detection_blocks_overlapping_rental(): void
    {
        $unit = Unit::where('code', 'PS4-02')->first() ?? Unit::first();
        $unit->update(['status' => Unit::STATUS_AVAILABLE]);
        $package = RentalPackage::where('console_type', 'PS4')->first() ?? RentalPackage::first();
        $customer = Customer::first();

        $baseDate = now()->addDays(3);
        $start1 = (clone $baseDate)->setTime(13, 0);
        $end1 = (clone $start1)->addHours(3); // 13:00 - 16:00

        // Buat jadwal pertama
        Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->kasir->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $start1,
            'planned_end_time' => $end1,
            'package_price' => $package->price,
            'total_amount' => $package->price,
            'status' => Rental::STATUS_BOOKED,
        ]);

        // Coba buat jadwal kedua yang bertabrakan di unit yang sama (14:00 - 17:00)
        $startOverlap = (clone $baseDate)->setTime(14, 0);

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'start_immediately' => '0',
            'start_time' => $startOverlap->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHasErrors('unit_id');
    }

    public function test_non_overlapping_schedule_on_same_unit_is_allowed(): void
    {
        $unit = Unit::where('code', 'PS4-02')->first() ?? Unit::first();
        $unit->update(['status' => Unit::STATUS_AVAILABLE]);
        $package = RentalPackage::where('console_type', 'PS4')->first() ?? RentalPackage::first();
        $customer = Customer::first();

        $baseDate = now()->addDays(4);
        $start1 = (clone $baseDate)->setTime(10, 0);
        $end1 = (clone $start1)->addHours(2); // 10:00 - 12:00

        // Jadwal 1
        Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->kasir->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $start1,
            'planned_end_time' => $end1,
            'package_price' => $package->price,
            'total_amount' => $package->price,
            'status' => Rental::STATUS_BOOKED,
        ]);

        // Jadwal 2 dimulai setelah jadwal 1 selesai (12:00 ke atas, misal 13:00)
        $start2 = (clone $baseDate)->setTime(13, 0);

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'start_immediately' => '0',
            'start_time' => $start2->format('Y-m-d H:i:s'),
            'discount' => 0,
            'notes' => 'Jadwal kedua tidak bentrok',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('rentals', [
            'unit_id' => $unit->id,
            'notes' => 'Jadwal kedua tidak bentrok',
        ]);
    }

    public function test_incompatible_console_type_is_blocked(): void
    {
        $ps3Unit = Unit::where('type', 'PS3')->first();
        $ps5Package = RentalPackage::where('console_type', 'PS5')->first();
        $customer = Customer::first();

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $ps3Unit->id,
            'package_id' => $ps5Package->id,
            'start_immediately' => '1',
        ]);

        $response->assertSessionHasErrors('package_id');
    }

    public function test_unit_in_maintenance_cannot_be_rented(): void
    {
        $maintenanceUnit = Unit::where('status', Unit::STATUS_MAINTENANCE)->first();
        if (! $maintenanceUnit) {
            $maintenanceUnit = Unit::first();
            $maintenanceUnit->update(['status' => Unit::STATUS_MAINTENANCE]);
        }

        $package = RentalPackage::first();
        $customer = Customer::first();

        $response = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $customer->id,
            'unit_id' => $maintenanceUnit->id,
            'package_id' => $package->id,
            'start_immediately' => '1',
        ]);

        $response->assertSessionHasErrors('unit_id');
    }

    public function test_cashier_is_blocked_from_deleting_rental(): void
    {
        $rental = Rental::where('status', Rental::STATUS_BOOKED)->first();

        $response = $this->actingAs($this->kasir)->delete(route('rentals.destroy', $rental));
        $response->assertStatus(403);

        $this->assertDatabaseHas('rentals', ['id' => $rental->id]);
    }

    public function test_admin_can_delete_unstarted_rental(): void
    {
        $rental = Rental::where('status', Rental::STATUS_BOOKED)->first();
        $unit = $rental->unit;

        $response = $this->actingAs($this->admin)->delete(route('rentals.destroy', $rental));
        $response->assertRedirect(route('rentals.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('rentals', ['id' => $rental->id]);
    }

    public function test_active_or_completed_rental_cannot_be_deleted(): void
    {
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();

        $response = $this->actingAs($this->admin)->delete(route('rentals.destroy', $activeRental));
        $response->assertRedirect(route('rentals.show', $activeRental));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('rentals', ['id' => $activeRental->id]);
    }
}
