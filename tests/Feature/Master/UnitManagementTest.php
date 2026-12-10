<?php

namespace Tests\Feature\Master;

use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnitManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, UnitSeeder::class]);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/units');
        $response->assertRedirect('/login');
    }

    public function test_customer_is_blocked_from_internal_unit_management(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/units');
        $response->assertStatus(403);
    }

    public function test_cashier_can_view_units_and_details(): void
    {
        $response = $this->actingAs($this->kasir)->get('/units');
        $response->assertStatus(200);
        $response->assertSee('PS5-01');

        $unit = Unit::where('code', 'PS5-01')->first();
        $detailResponse = $this->actingAs($this->kasir)->get(route('units.show', $unit));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($unit->name);
    }

    public function test_cashier_can_update_unit_status(): void
    {
        $unit = Unit::where('code', 'PS5-01')->first();

        // Ubah ke maintenance
        $response = $this->actingAs($this->kasir)->patch(route('units.status.update', $unit), [
            'status' => Unit::STATUS_MAINTENANCE,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(Unit::STATUS_MAINTENANCE, $unit->fresh()->status);

        // Kembalikan ke available
        $response = $this->actingAs($this->kasir)->patch(route('units.status.update', $unit), [
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(Unit::STATUS_AVAILABLE, $unit->fresh()->status);
    }

    public function test_cashier_cannot_change_status_of_in_use_unit(): void
    {
        $unit = Unit::where('code', 'PS5-03')->first();
        $unit->update(['status' => Unit::STATUS_IN_USE]);
        $this->assertEquals(Unit::STATUS_IN_USE, $unit->status);

        $response = $this->actingAs($this->kasir)->patch(route('units.status.update', $unit), [
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(Unit::STATUS_IN_USE, $unit->fresh()->status);
    }

    public function test_cashier_is_blocked_from_creating_unit(): void
    {
        $response = $this->actingAs($this->kasir)->get('/units/create');
        $response->assertStatus(403);

        $response = $this->actingAs($this->kasir)->post('/units', [
            'code' => 'PS5-99',
            'name' => 'Stasiun Ilegal',
            'type' => 'PS5',
            'status' => 'available',
        ]);
        $response->assertStatus(403);
    }

    public function test_cashier_is_blocked_from_editing_and_deleting_unit(): void
    {
        $unit = Unit::where('code', 'PS5-01')->first();

        $response = $this->actingAs($this->kasir)->get(route('units.edit', $unit));
        $response->assertStatus(403);

        $response = $this->actingAs($this->kasir)->delete(route('units.destroy', $unit));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_units_with_search_and_filters(): void
    {
        $response = $this->actingAs($this->admin)->get('/units?search=Pro');
        $response->assertStatus(200);
        $response->assertSee('PS4-01');
        $response->assertDontSee('PS5-01');

        $filterResponse = $this->actingAs($this->admin)->get('/units?type=PS3');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('PS3-01');
        $filterResponse->assertDontSee('PS5-01');
    }

    public function test_admin_can_create_new_unit_with_photo(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('ps5_station.jpg', 600, 400);

        $response = $this->actingAs($this->admin)->post('/units', [
            'code' => 'PS5-09',
            'name' => 'PlayStation 5 VIP Room #9',
            'type' => 'PS5',
            'serial_number' => 'CFI-VIP-009',
            'status' => 'available',
            'photo' => $photo,
            'description' => 'Fasilitas TV 65 inch dan 4 controller.',
        ]);

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');

        $unit = Unit::where('code', 'PS5-09')->first();
        $this->assertNotNull($unit);
        $this->assertEquals('PlayStation 5 VIP Room #9', $unit->name);
        $this->assertNotNull($unit->photo);
        Storage::disk('public')->assertExists($unit->photo);
    }

    public function test_admin_can_update_unit(): void
    {
        $unit = Unit::where('code', 'PS5-01')->first();

        $response = $this->actingAs($this->admin)->put(route('units.update', $unit), [
            'code' => 'PS5-01',
            'name' => 'PlayStation 5 Disc Edition #1 Updated',
            'type' => 'PS5',
            'serial_number' => 'NEW-SN-001',
            'status' => 'available',
            'description' => 'Catatan baru diupdate.',
        ]);

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');

        $unit->refresh();
        $this->assertEquals('PlayStation 5 Disc Edition #1 Updated', $unit->name);
        $this->assertEquals('NEW-SN-001', $unit->serial_number);
    }

    public function test_admin_cannot_delete_in_use_unit(): void
    {
        $inUseUnit = Unit::where('status', Unit::STATUS_IN_USE)->first()
            ?? tap(Unit::where('code', 'PS5-03')->first())->update(['status' => Unit::STATUS_IN_USE]);

        $response = $this->actingAs($this->admin)->delete(route('units.destroy', $inUseUnit));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('units', ['id' => $inUseUnit->id]);
    }

    public function test_admin_can_delete_available_unit(): void
    {
        $unit = Unit::create([
            'code' => 'PS3-DELETE',
            'name' => 'Konsol Uji Hapus',
            'type' => 'PS3',
            'status' => Unit::STATUS_AVAILABLE,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('units.destroy', $unit));

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }

    public function test_catalog_displays_unit_image_when_photo_exists_and_fallback_when_empty(): void
    {
        $unitWithoutPhoto = Unit::create([
            'code' => 'PS4-NO-PHOTO',
            'name' => 'PlayStation 4 Tanpa Foto',
            'type' => Unit::TYPE_PS4,
            'status' => Unit::STATUS_AVAILABLE,
            'photo' => null,
        ]);

        $response = $this->get(route('catalog.units'));

        $response->assertStatus(200);
        $response->assertSee('units/ps5-Disc-Edition.png', false);
        $response->assertSee('alt="PlayStation 5 Disc Edition #1 (PS5)"', false);
        $response->assertSee($unitWithoutPhoto->name);
        $response->assertSee('PS4 Gaming Station');
    }

    public function test_removing_photo_on_one_unit_does_not_delete_shared_model_asset(): void
    {
        $ps5One = Unit::where('code', 'PS5-01')->firstOrFail();

        $response = $this->actingAs($this->admin)->put(route('units.update', $ps5One), [
            'code' => $ps5One->code,
            'name' => $ps5One->name,
            'type' => $ps5One->type,
            'serial_number' => $ps5One->serial_number,
            'status' => $ps5One->status,
            'description' => $ps5One->description,
            'remove_photo' => '1',
        ]);

        $response->assertRedirect(route('units.index'));
        $this->assertNull($ps5One->fresh()->photo);
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists('units/ps5-Disc-Edition.png'));
    }
}
