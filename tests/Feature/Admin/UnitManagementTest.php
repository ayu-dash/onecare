<?php

namespace Tests\Feature\Admin;

use App\Enums\UnitStatus;
use App\Models\Unit;
use App\Models\User;
use Tests\TestCase;

class UnitManagementTest extends TestCase
{
    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_unit_index(): void
    {
        Unit::factory()->count(2)->create();

        $response = $this->actingAs($this->admin())->get(route('unit.index'));

        $response->assertOk();
        $response->assertViewIs('admin.unit');
        $response->assertViewHas('units');
        $response->assertViewHas('stats');
    }

    public function test_guest_cannot_access_unit_index(): void
    {
        $this->get(route('unit.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_unit_index(): void
    {
        $tenant = User::factory()->tenant()->create();

        $this->actingAs($tenant)->get(route('unit.index'))->assertForbidden();
    }

    public function test_admin_can_create_unit(): void
    {
        $response = $this->actingAs($this->admin())->post(route('unit.store'), [
            'kode' => 'A-0101',
            'nama' => 'Tower A - 0101',
            'gedung' => 'Tower A',
            'tipe' => '2BR',
            'lantai' => 1,
            'luas' => 54,
            'harga' => '8000000',
            'status' => UnitStatus::Tersedia->value,
        ]);

        $response->assertRedirect(route('unit.index'));
        $this->assertDatabaseHas('units', [
            'kode' => 'A-0101',
            'nama' => 'Tower A - 0101',
            'gedung' => 'Tower A',
            'lantai' => 1,
            'luas' => 54,
            'status' => UnitStatus::Tersedia->value,
        ]);
    }

    public function test_admin_can_update_unit(): void
    {
        $unit = Unit::factory()->create(['kode' => 'B-0202']);

        $response = $this->actingAs($this->admin())->put(route('unit.update', $unit), [
            'kode' => 'B-0202',
            'nama' => 'Tower B - 0202 Updated',
            'gedung' => 'Tower B',
            'tipe' => '1BR',
            'lantai' => 2,
            'luas' => 36,
            'harga' => '5000000',
            'status' => UnitStatus::DalamPerbaikan->value,
        ]);

        $response->assertRedirect(route('unit.index'));
        $this->assertDatabaseHas('units', [
            'id' => $unit->id,
            'nama' => 'Tower B - 0202 Updated',
            'gedung' => 'Tower B',
            'lantai' => 2,
            'luas' => 36,
            'status' => UnitStatus::DalamPerbaikan->value,
        ]);
    }

    public function test_admin_can_delete_unit(): void
    {
        $unit = Unit::factory()->create();

        $response = $this->actingAs($this->admin())->delete(route('unit.destroy', $unit));

        $response->assertRedirect(route('unit.index'));
        $this->assertSoftDeleted('units', ['id' => $unit->id]);
    }

    public function test_unit_store_requires_valid_data(): void
    {
        $response = $this->actingAs($this->admin())->post(route('unit.store'), []);

        $response->assertSessionHasErrors(['kode', 'nama', 'gedung', 'tipe', 'lantai', 'luas', 'harga_sewa', 'status']);
    }
}
