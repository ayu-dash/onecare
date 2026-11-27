<?php

namespace Tests\Feature\Admin;

use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Tests\TestCase;

class TenantManagementTest extends TestCase
{
    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_tenant_index(): void
    {
        Tenant::factory()->count(2)->create();

        $response = $this->actingAs($this->admin())->get(route('tenant.index'));

        $response->assertOk();
        $response->assertViewIs('admin.tenant');
    }

    public function test_admin_can_create_tenant(): void
    {
        $unit = Unit::factory()->tersedia()->create();

        $response = $this->actingAs($this->admin())->post(route('tenant.store'), [
            'nama' => 'Tenant Baru',
            'email' => 'tenantbaru@onecare.test',
            'hp' => '08123456789',
            'usaha' => 'PT Test',
            'unit' => $unit->kode,
            'mulai' => '2026-01-01',
            'akhir' => '2027-01-01',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('tenant.index'));
        $this->assertDatabaseHas('users', ['email' => 'tenantbaru@onecare.test', 'role' => 'tenant']);
        $this->assertDatabaseHas('tenants', ['unit_id' => $unit->id, 'nama_usaha' => 'PT Test']);
    }

    public function test_admin_can_view_tenant_detail(): void
    {
        $tenant = Tenant::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('tenant.show', $tenant));

        $response->assertOk();
        $response->assertViewIs('admin.tenant-detail');
        $response->assertViewHas('tenant');
    }

    public function test_admin_can_update_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $unit = Unit::factory()->create();

        $response = $this->actingAs($this->admin())->put(route('tenant.update', $tenant), [
            'nama' => 'Nama Update',
            'email' => $tenant->user->email,
            'hp' => '0800000000',
            'usaha' => 'Usaha Update',
            'unit_id' => $unit->id,
            'mulai' => '2026-02-01',
            'akhir' => '2027-02-01',
        ]);

        $response->assertRedirect(route('tenant.index'));
        $this->assertDatabaseHas('tenants', ['id' => $tenant->id, 'unit_id' => $unit->id, 'nama_usaha' => 'Usaha Update']);
    }

    public function test_admin_can_delete_tenant(): void
    {
        $tenant = Tenant::factory()->create();

        $response = $this->actingAs($this->admin())->delete(route('tenant.destroy', $tenant));

        $response->assertRedirect(route('tenant.index'));
        $this->assertSoftDeleted('tenants', ['id' => $tenant->id]);
    }

    public function test_tenant_store_validates_required_fields(): void
    {
        $response = $this->actingAs($this->admin())->post(route('tenant.store'), []);

        $response->assertSessionHasErrors(['nama', 'email', 'hp', 'unit_id', 'mulai', 'akhir', 'password']);
    }

    public function test_expired_tenants_are_deactivated_by_command(): void
    {
        $tenant = Tenant::factory()->create([
            'tanggal_akhir_sewa' => now()->subDay()->toDateString(),
        ]);
        $tenant->user->update(['is_active' => true]);

        $this->artisan('tenants:deactivate-expired')->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'id' => $tenant->user_id,
            'is_active' => false,
        ]);
    }

    public function test_kedaluwarsa_filter_returns_expired_tenants(): void
    {
        Tenant::factory()->create(['tanggal_akhir_sewa' => now()->subDay()->toDateString()]);
        Tenant::factory()->create(['tanggal_akhir_sewa' => now()->addMonth()->toDateString()]);

        $response = $this->actingAs($this->admin())->get(route('tenant.index', ['status' => 'kedaluwarsa']));

        $response->assertOk();
        $response->assertViewHas('tenants', fn ($tenants) => $tenants->count() === 1);
    }

    public function test_extending_expired_tenant_reactivates_user_and_syncs_unit(): void
    {
        $unit = Unit::factory()->tersedia()->create();
        $tenant = Tenant::factory()->create([
            'unit_id' => $unit->id,
            'tanggal_akhir_sewa' => now()->subDay()->toDateString(),
        ]);
        $tenant->user->update(['is_active' => false]);

        $response = $this->actingAs($this->admin())->put(route('tenant.update', $tenant), [
            'nama' => $tenant->user->name,
            'email' => $tenant->user->email,
            'hp' => $tenant->no_hp,
            'usaha' => $tenant->nama_usaha,
            'unit_id' => $tenant->unit_id,
            'mulai' => $tenant->tanggal_mulai_sewa->toDateString(),
            'akhir' => now()->addYear()->toDateString(),
        ]);

        $response->assertRedirect(route('tenant.index'));
        $this->assertDatabaseHas('users', ['id' => $tenant->user_id, 'is_active' => true]);
        $this->assertDatabaseHas('units', ['id' => $tenant->unit_id, 'status' => 'Tersewa']);
    }
}
