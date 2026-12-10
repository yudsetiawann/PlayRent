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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TaskB4StatusLogTest extends TestCase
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
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;
        $this->unit = Unit::create(['code' => 'PS5-B4', 'name' => 'PS5 B4', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 1 Jam', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_status_logs_are_written_on_every_transition_and_not_on_failed_transitions(): void
    {
        $this->assertTrue(Schema::hasTable('rental_status_logs'));

        // 1. Create booking -> 1 log (null -> booked)
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_time' => '2026-12-10 15:00:00',
        ])->assertRedirect();

        $rental = Rental::latest('id')->firstOrFail();
        $this->assertEquals(1, DB::table('rental_status_logs')->where('rental_id', $rental->id)->count());

        // 2. Start -> 2 logs (booked -> in_progress)
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 15, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/start")->assertSessionHas('success');
        $this->assertEquals(2, DB::table('rental_status_logs')->where('rental_id', $rental->id)->count());

        // 3. Extend -> 3 logs (in_progress -> in_progress)
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/extend", ['additional_hours' => 1])->assertSessionHas('success');
        $this->assertEquals(3, DB::table('rental_status_logs')->where('rental_id', $rental->id)->count());

        // 4. Failed transition (start again) -> still 3 logs
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/start")->assertSessionHas('error');
        $this->assertEquals(3, DB::table('rental_status_logs')->where('rental_id', $rental->id)->count());

        // 5. Finish -> 4 logs (in_progress -> completed)
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 17, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish")->assertSessionHas('success');
        $this->assertEquals(4, DB::table('rental_status_logs')->where('rental_id', $rental->id)->count());

        // UI detail shows status history
        $this->actingAs($this->kasir)->get("/rentals/{$rental->id}")
            ->assertStatus(200)
            ->assertSee('Riwayat Perubahan Status');
    }

    public function test_no_show_command_writes_status_log_with_null_user_id(): void
    {
        $booking = Rental::create([
            'rental_code' => 'TRX-B4-NS',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 14:00:00',
            'planned_end_time' => '2026-12-10 15:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 35, 0, 'Asia/Jakarta'));
        $this->artisan('rentals:cancel-no-shows')->assertExitCode(0);

        $log = DB::table('rental_status_logs')->where('rental_id', $booking->id)->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertEquals('booked', $log->from_status);
        $this->assertEquals('cancelled', $log->to_status);
        $this->assertNull($log->user_id);
    }
}
