<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DeletionIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        Permission::firstOrCreate(['name' => 'units.delete']);
        Permission::firstOrCreate(['name' => 'packages.delete']);
        $adminRole->givePermissionTo(['units.delete', 'packages.delete']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->customer = Customer::create([
            'code' => 'CUST-TEST-001',
            'name' => 'Budi Santoso',
            'phone' => '081234567899',
            'identity_type' => 'ktp',
            'identity_number' => '3201010101010099',
            'address' => 'Jl. Test No. 1',
        ]);
    }

    /**
     * Memastikan penghapusan unit yang memiliki riwayat transaksi rental ditolak dengan ramah
     * dan tidak memicu fatal QueryException / HTTP Error 500.
     */
    public function test_cannot_delete_unit_with_rental_history(): void
    {
        $package = RentalPackage::create([
            'name' => 'Paket Reguler 1 Jam',
            'unit_type' => 'PS5',
            'duration_hours' => 1,
            'price' => 15000,
            'is_active' => true,
        ]);

        $unit = Unit::create([
            'code' => 'PS5-TEST',
            'name' => 'PlayStation 5 Test',
            'type' => 'PS5',
            'serial_number' => 'SN-PS5-TEST',
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        Rental::create([
            'rental_code' => 'RNT-202611-9001',
            'customer_id' => $this->customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->admin->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now()->subHours(2),
            'planned_end_time' => now()->subHour(),
            'actual_end_time' => now()->subHour(),
            'package_price' => 15000,
            'additional_hours' => 0,
            'additional_fee' => 0,
            'overdue_minutes' => 0,
            'penalty_fee' => 0,
            'discount' => 0,
            'total_amount' => 15000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('units.destroy', $unit));

        $response->assertStatus(302);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('units', ['id' => $unit->id]);
    }

    /**
     * Memastikan penghapusan paket tarif yang memiliki riwayat transaksi rental ditolak dengan ramah
     * dan tidak memicu fatal QueryException / HTTP Error 500.
     */
    public function test_cannot_delete_package_with_rental_history(): void
    {
        $package = RentalPackage::create([
            'name' => 'Paket Reguler 2 Jam',
            'unit_type' => 'PS4',
            'duration_hours' => 2,
            'price' => 20000,
            'is_active' => true,
        ]);

        $unit = Unit::create([
            'code' => 'PS4-TEST',
            'name' => 'PlayStation 4 Test',
            'type' => 'PS4',
            'serial_number' => 'SN-PS4-TEST',
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        Rental::create([
            'rental_code' => 'RNT-202611-9002',
            'customer_id' => $this->customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->admin->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now()->subHours(3),
            'planned_end_time' => now()->subHour(),
            'actual_end_time' => now()->subHour(),
            'package_price' => 20000,
            'additional_hours' => 0,
            'additional_fee' => 0,
            'overdue_minutes' => 0,
            'penalty_fee' => 0,
            'discount' => 0,
            'total_amount' => 20000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('packages.destroy', $package));

        $response->assertStatus(302);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('rental_packages', ['id' => $package->id]);
    }
}
