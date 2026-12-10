<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Phase3MasterCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
    }

    public function test_unit_crud_search_filter_pagination_and_validation(): void
    {
        // Create valid
        $this->actingAs($this->admin)->post('/units', [
            'code' => 'PS5-CRUD-01',
            'name' => 'PS5 CRUD Test',
            'type' => 'PS5',
            'serial_number' => 'SN-CRUD-001',
            'status' => 'available',
            'description' => 'Unit uji CRUD',
        ])->assertRedirect('/units');

        $unit = Unit::where('code', 'PS5-CRUD-01')->firstOrFail();

        // Read list + search + filter + detail
        $this->actingAs($this->admin)->get('/units?search=PS5-CRUD-01&type=PS5&status=available')
            ->assertStatus(200)
            ->assertSee('PS5 CRUD Test');
        $this->actingAs($this->admin)->get("/units/{$unit->id}")->assertStatus(200);

        // Validation: empty, duplicate code, invalid type, too long
        $this->actingAs($this->admin)->post('/units', [
            'code' => 'PS5-CRUD-01',
            'name' => '',
            'type' => 'XBOX',
            'status' => 'broken',
        ])->assertSessionHasErrors(['code', 'name', 'type', 'status']);

        $this->actingAs($this->admin)->post('/units', [
            'code' => str_repeat('A', 60),
            'name' => str_repeat('B', 300),
            'type' => 'PS4',
            'status' => 'available',
        ])->assertSessionHasErrors(['code', 'name']);

        // Update
        $this->actingAs($this->admin)->put("/units/{$unit->id}", [
            'code' => 'PS5-CRUD-01',
            'name' => 'PS5 CRUD Updated',
            'type' => 'PS5',
            'status' => 'maintenance',
        ])->assertRedirect('/units');
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => 'PS5 CRUD Updated', 'status' => 'maintenance']);

        // Delete unused unit
        $this->actingAs($this->admin)->delete("/units/{$unit->id}")->assertRedirect('/units');
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }

    public function test_package_crud_validation_and_price_snapshot_isolation(): void
    {
        // Create
        $this->actingAs($this->admin)->post('/packages', [
            'name' => 'Paket CRUD 2 Jam',
            'console_type' => 'PS4',
            'duration_hours' => 2,
            'price' => 20000,
            'hourly_overdue_penalty' => 15000,
            'is_active' => 1,
        ])->assertRedirect('/packages');

        $pkg = RentalPackage::where('name', 'Paket CRUD 2 Jam')->firstOrFail();

        // Validation: negative/zero price, duration <= 0, empty name
        $this->actingAs($this->admin)->post('/packages', [
            'name' => '',
            'console_type' => 'INVALID',
            'duration_hours' => 0,
            'price' => -5000,
            'hourly_overdue_penalty' => -100,
        ])->assertSessionHasErrors(['name', 'console_type', 'duration_hours', 'price', 'hourly_overdue_penalty']);

        // Snapshot test: create rental with old price 20000, then update package price to 35000
        $unit = Unit::create(['code' => 'PS4-SNAP', 'name' => 'PS4 Snap', 'type' => 'PS4', 'status' => 'available']);
        $customer = Customer::create(['code' => 'CUST-SNAP', 'name' => 'Cust Snap', 'phone' => '081200001111', 'identity_type' => 'ktp']);

        $rental = Rental::create([
            'rental_code' => 'TRX-SNAP-01',
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => $pkg->price,
            'total_amount' => $pkg->price,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $this->actingAs($this->admin)->put("/packages/{$pkg->id}", [
            'name' => 'Paket CRUD 2 Jam',
            'console_type' => 'PS4',
            'duration_hours' => 2,
            'price' => 35000,
            'hourly_overdue_penalty' => 25000,
            'is_active' => 1,
        ])->assertRedirect('/packages');

        $rental->refresh();
        $this->assertEquals(20000.0, (float) $rental->package_price, 'Harga paket pada transaksi lama tidak boleh ikut berubah');
        $this->assertEquals(20000.0, (float) $rental->total_amount, 'Total tagihan transaksi lama tidak boleh ikut berubah');
    }

    public function test_customer_crud_and_validation(): void
    {
        $this->actingAs($this->kasir)->post('/customers', [
            'name' => 'Pelanggan CRUD',
            'phone' => '081234567800',
            'identity_type' => 'ktp',
            'identity_number' => '3171000000000001',
            'address' => 'Jl. Audit No. 1',
        ])->assertRedirect('/customers');

        $customer = Customer::where('phone', '081234567800')->firstOrFail();

        $this->actingAs($this->kasir)->get('/customers?search=Pelanggan+CRUD')->assertStatus(200)->assertSee('Pelanggan CRUD');
        $this->actingAs($this->kasir)->get("/customers/{$customer->id}")->assertStatus(200);

        // Validation: empty name/phone, invalid identity_type
        $this->actingAs($this->kasir)->post('/customers', [
            'name' => '',
            'phone' => '',
            'identity_type' => 'passport',
        ])->assertSessionHasErrors(['name', 'phone', 'identity_type']);

        // Update
        $this->actingAs($this->kasir)->put("/customers/{$customer->id}", [
            'name' => 'Pelanggan CRUD Edited',
            'phone' => '081234567800',
            'identity_type' => 'sim',
        ])->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Pelanggan CRUD Edited']);

        // Delete by admin
        $this->actingAs($this->admin)->delete("/customers/{$customer->id}")->assertRedirect('/customers');
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_user_and_role_crud(): void
    {
        // Create user
        $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'Kasir Baru',
            'email' => 'kasirbaru@playrent.test',
            'phone' => '081299990001',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'kasir',
            'is_active' => 1,
        ])->assertRedirect('/admin/users');

        $user = User::where('email', 'kasirbaru@playrent.test')->firstOrFail();
        $this->assertTrue($user->hasRole('kasir'));

        // Update user
        $this->actingAs($this->admin)->put("/admin/users/{$user->id}", [
            'name' => 'Kasir Baru Updated',
            'email' => 'kasirbaru@playrent.test',
            'phone' => '081299990001',
            'role' => 'kasir',
            'is_active' => 0,
        ])->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => 0]);

        // Delete user
        $this->actingAs($this->admin)->delete("/admin/users/{$user->id}")->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        // Role CRUD
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'supervisor',
            'permissions' => ['units.view', 'rentals.view'],
        ])->assertRedirect('/admin/roles');

        $role = Role::where('name', 'supervisor')->firstOrFail();
        $this->actingAs($this->admin)->put("/admin/roles/{$role->id}", [
            'name' => 'supervisor',
            'permissions' => ['units.view', 'rentals.view', 'reports.view'],
        ])->assertRedirect('/admin/roles');
        $this->assertTrue($role->fresh()->hasPermissionTo('reports.view'));

        $this->actingAs($this->admin)->delete("/admin/roles/{$role->id}")->assertRedirect('/admin/roles');
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_deleting_referenced_master_data_is_gracefully_rejected_not_500(): void
    {
        $unit = Unit::create(['code' => 'PS5-FK', 'name' => 'PS5 FK', 'type' => 'PS5', 'status' => 'available']);
        $pkg = RentalPackage::create([
            'name' => 'Pkg FK', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
        $cust = Customer::create(['code' => 'CUST-FK', 'name' => 'Cust FK', 'phone' => '081277776666', 'identity_type' => 'ktp']);

        Rental::create([
            'rental_code' => 'TRX-FK-01',
            'customer_id' => $cust->id,
            'unit_id' => $unit->id,
            'package_id' => $pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHour(),
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        // Delete unit referenced by rental
        $resUnit = $this->actingAs($this->admin)->delete("/units/{$unit->id}");
        $this->assertNotEquals(500, $resUnit->getStatusCode(), 'Hapus unit terpakai tidak boleh error 500');
        $resUnit->assertSessionHas('error');
        $this->assertDatabaseHas('units', ['id' => $unit->id]);

        // Delete package referenced by rental
        $resPkg = $this->actingAs($this->admin)->delete("/packages/{$pkg->id}");
        $this->assertNotEquals(500, $resPkg->getStatusCode(), 'Hapus paket terpakai tidak boleh error 500');
        $resPkg->assertSessionHas('error');
        $this->assertDatabaseHas('rental_packages', ['id' => $pkg->id]);

        // Delete customer referenced by rental
        $resCust = $this->actingAs($this->admin)->delete("/customers/{$cust->id}");
        $this->assertNotEquals(500, $resCust->getStatusCode(), 'Hapus pelanggan terpakai tidak boleh error 500');
        $resCust->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $cust->id]);
    }

    public function test_maintenance_unit_cannot_be_rented_or_started(): void
    {
        $unit = Unit::create(['code' => 'PS5-MNT', 'name' => 'PS5 Maint', 'type' => 'PS5', 'status' => Unit::STATUS_MAINTENANCE]);
        $pkg = RentalPackage::create([
            'name' => 'Pkg Mnt', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
        $cust = Customer::create(['code' => 'CUST-MNT', 'name' => 'Cust Mnt', 'phone' => '081266665555', 'identity_type' => 'ktp']);

        // Walk-in rent on maintenance unit
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $cust->id,
            'unit_id' => $unit->id,
            'package_id' => $pkg->id,
            'start_immediately' => '1',
            'discount' => 0,
        ])->assertSessionHasErrors('unit_id');

        // Start booked rental when unit turned maintenance
        $booked = Rental::create([
            'rental_code' => 'TRX-MNT-01',
            'customer_id' => $cust->id,
            'unit_id' => $unit->id,
            'package_id' => $pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now(),
            'planned_end_time' => now()->addHour(),
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$booked->id}/start")
            ->assertSessionHas('error');
        $this->assertEquals(Rental::STATUS_BOOKED, $booked->fresh()->status);
    }
}
