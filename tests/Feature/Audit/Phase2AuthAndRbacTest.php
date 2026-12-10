<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Phase2AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelangganA;

    protected User $pelangganB;

    protected Unit $unit;

    protected RentalPackage $package;

    protected Customer $customer;

    protected Rental $rentalA;

    protected Rental $rentalB;

    protected Payment $paymentB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelangganA = User::where('email', 'pelanggan@playrent.test')->firstOrFail();

        $this->pelangganB = User::factory()->create([
            'name' => 'Pelanggan B',
            'email' => 'pelangganb@playrent.test',
            'is_active' => true,
        ]);
        $this->pelangganB->assignRole('pelanggan');

        $customerB = Customer::create([
            'user_id' => $this->pelangganB->id,
            'code' => 'CUST-AUDIT-B',
            'name' => 'Pelanggan B',
            'phone' => '081299998888',
            'identity_type' => 'ktp',
        ]);

        $this->customer = $this->pelangganA->customer;

        $this->unit = Unit::create([
            'code' => 'PS5-AUD-01',
            'name' => 'PS5 Audit 1',
            'type' => Unit::TYPE_PS5,
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        $this->package = RentalPackage::create([
            'name' => 'Paket Audit PS5',
            'console_type' => RentalPackage::CONSOLE_PS5,
            'duration_hours' => 1,
            'price' => 15000,
            'hourly_overdue_penalty' => 20000,
            'is_active' => true,
        ]);

        $this->rentalA = Rental::create([
            'rental_code' => 'TRX-AUD-A',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->package->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(3),
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->rentalB = Rental::create([
            'rental_code' => 'TRX-AUD-B',
            'customer_id' => $customerB->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->package->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(4),
            'planned_end_time' => now()->addHours(5),
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $this->paymentB = Payment::create([
            'payment_code' => 'PAY-AUD-B',
            'rental_id' => $this->rentalB->id,
            'cashier_id' => $this->kasir->id,
            'amount' => 15000,
            'cash_tendered' => 20000,
            'cash_change' => 5000,
            'payment_method' => Payment::METHOD_CASH,
            'payment_date' => now(),
        ]);
    }

    public function test_auth_registration_creates_user_pelanggan_role_and_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi.audit@playrent.test',
            'phone' => '08123450000',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'budi.audit@playrent.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('pelanggan'));
        $this->assertNotNull($user->customer);
    }

    public function test_auth_registration_validation_errors(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'password' => '123',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'password']);
        $this->assertGuest();
    }

    public function test_auth_login_logout_and_inactive_user_blocked(): void
    {
        // Login valid
        $this->post('/login', [
            'email' => 'kasir@playrent.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->kasir);

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Inactive user
        $inactive = User::factory()->create([
            'email' => 'nonaktif@playrent.test',
            'password' => Hash::make('password'),
            'is_active' => false,
        ]);
        $inactive->assignRole('kasir');

        $this->post('/login', [
            'email' => 'nonaktif@playrent.test',
            'password' => 'password',
        ])->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_horizontal_access_isolation_for_pelanggan(): void
    {
        // Pelanggan A tidak boleh melihat booking Pelanggan B
        $this->actingAs($this->pelangganA)
            ->get(route('customer.bookings.show', $this->rentalB))
            ->assertStatus(403);

        // Pelanggan A tidak boleh membatalkan booking Pelanggan B
        $this->actingAs($this->pelangganA)
            ->post(route('customer.bookings.cancel', $this->rentalB), [
                'cancellation_reason' => 'Coba batalkan milik orang lain',
            ])
            ->assertStatus(403);

        $this->assertDatabaseHas('rentals', [
            'id' => $this->rentalB->id,
            'status' => Rental::STATUS_BOOKED,
        ]);

        // Pelanggan A tidak boleh mencetak struk milik Pelanggan B
        $this->actingAs($this->pelangganA)
            ->get(route('payments.receipt', $this->paymentB))
            ->assertStatus(403);
    }

    public function test_rbac_access_matrix_across_all_roles(): void
    {
        $role = Role::where('name', 'kasir')->firstOrFail();

        $cases = [
            // [method, uri, guest, pelanggan, kasir, admin]
            ['GET', '/', 200, 200, 200, 200],
            ['GET', '/katalog/unit', 200, 200, 200, 200],
            ['GET', '/katalog/paket', 200, 200, 200, 200],
            ['GET', '/dashboard', 302, 200, 200, 200],
            ['GET', '/profile', 302, 200, 200, 200],

            // Units
            ['GET', '/units', 302, 403, 200, 200],
            ['GET', '/units/create', 302, 403, 403, 200],
            ['GET', "/units/{$this->unit->id}", 302, 403, 200, 200],
            ['GET', "/units/{$this->unit->id}/edit", 302, 403, 403, 200],

            // Packages
            ['GET', '/packages', 302, 403, 200, 200],
            ['GET', '/packages/create', 302, 403, 403, 200],
            ['GET', "/packages/{$this->package->id}", 302, 403, 200, 200],
            ['GET', "/packages/{$this->package->id}/edit", 302, 403, 403, 200],

            // Customers
            ['GET', '/customers', 302, 403, 200, 200],
            ['GET', '/customers/create', 302, 403, 200, 200],
            ['GET', "/customers/{$this->customer->id}", 302, 403, 200, 200],
            ['GET', "/customers/{$this->customer->id}/edit", 302, 403, 200, 200],

            // Rentals & Operations
            ['GET', '/rentals', 302, 403, 200, 200],
            ['GET', '/rentals/create', 302, 403, 200, 200],
            ['GET', "/rentals/{$this->rentalA->id}", 302, 403, 200, 200],
            ['GET', "/rentals/{$this->rentalA->id}/edit", 302, 403, 200, 200],
            ['GET', "/rentals/{$this->rentalA->id}/pay", 302, 403, 200, 200],

            // Payment receipt
            ['GET', "/payments/{$this->paymentB->id}/receipt", 302, 403, 200, 200],

            // Customer Portal
            ['GET', '/pelanggan/booking/baru', 302, 200, 403, 403],
            ['GET', '/pelanggan/riwayat-sewa', 302, 200, 403, 403],
            ['GET', "/pelanggan/riwayat-sewa/{$this->rentalA->id}", 302, 200, 403, 403],

            // Admin only
            ['GET', '/admin/users', 302, 403, 403, 200],
            ['GET', '/admin/users/create', 302, 403, 403, 200],
            ['GET', '/admin/roles', 302, 403, 403, 200],
            ['GET', '/admin/roles/create', 302, 403, 403, 200],
            ['GET', "/admin/roles/{$role->id}", 302, 403, 403, 200],
            ['GET', '/admin/reports', 302, 403, 403, 200],
            ['GET', '/admin/reports/pdf', 302, 403, 403, 200],
            ['GET', '/admin/reports/excel', 302, 403, 403, 200],
        ];

        $mismatches = [];

        foreach ($cases as [$method, $uri, $expGuest, $expPelanggan, $expKasir, $expAdmin]) {
            $actors = [
                'guest' => [null, $expGuest],
                'pelanggan' => [$this->pelangganA, $expPelanggan],
                'kasir' => [$this->kasir, $expKasir],
                'admin' => [$this->admin, $expAdmin],
            ];

            foreach ($actors as $actorName => [$user, $expectedStatus]) {
                if ($user) {
                    $res = $this->actingAs($user)->call($method, $uri);
                } else {
                    $this->app['auth']->forgetGuards();
                    $res = $this->call($method, $uri);
                }

                $actual = $res->getStatusCode();
                if ($actual !== $expectedStatus) {
                    $mismatches[] = "{$actorName} {$method} {$uri}: expected {$expectedStatus}, got {$actual}";
                }
            }
        }

        $this->assertEmpty($mismatches, "RBAC mismatches found:\n".implode("\n", $mismatches));
    }

    public function test_rbac_mutating_routes_for_kasir_and_pelanggan(): void
    {
        // Kasir tidak punya izin customers.delete, rentals.delete, units.store, packages.store
        $this->actingAs($this->kasir)
            ->post('/units', ['code' => 'TEST-U', 'name' => 'Test', 'type' => 'PS5', 'status' => 'available'])
            ->assertStatus(403);

        $this->actingAs($this->kasir)
            ->delete("/units/{$this->unit->id}")
            ->assertStatus(403);

        $this->actingAs($this->kasir)
            ->post('/packages', ['name' => 'Pkg', 'console_type' => 'PS5', 'duration_hours' => 1, 'price' => 10000, 'hourly_overdue_penalty' => 5000])
            ->assertStatus(403);

        $this->actingAs($this->kasir)
            ->delete("/packages/{$this->package->id}")
            ->assertStatus(403);

        $this->actingAs($this->kasir)
            ->delete("/customers/{$this->customer->id}")
            ->assertStatus(403);

        $this->actingAs($this->kasir)
            ->delete("/rentals/{$this->rentalA->id}")
            ->assertStatus(403);

        // Pelanggan tidak boleh akses POST operasional kasir
        $this->actingAs($this->pelangganA)
            ->post("/rentals/{$this->rentalA->id}/start")
            ->assertStatus(403);

        $this->actingAs($this->pelangganA)
            ->post("/rentals/{$this->rentalA->id}/pay", ['amount' => 15000, 'payment_method' => 'cash'])
            ->assertStatus(403);

        // Guest tidak boleh akses mutasi admin/kasir/pelanggan
        $this->app['auth']->forgetGuards();
        $this->post('/pelanggan/booking', [])->assertRedirect('/login');
        $this->post('/admin/users', [])->assertRedirect('/login');
        $this->put('/storage/audit-test.txt', ['content' => 'x'])->assertStatus(403);
    }

    public function test_password_reset_link_request(): void
    {
        $this->get('/forgot-password')->assertStatus(200);
        $this->post('/forgot-password', ['email' => 'pelanggan@playrent.test'])
            ->assertSessionHas('status');
    }
}
