<?php

namespace Tests\Feature\Tenant;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintManagementTest extends TestCase
{
    use RefreshDatabase;

    private function tenantUser(): array
    {
        $user = User::factory()->tenant()->create();
        $tenant = Tenant::factory()->for($user)->create();

        return [$user, $tenant];
    }

    public function test_tenant_can_view_dashboard(): void
    {
        [$user] = $this->tenantUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('tenant.dashboard');
        $response->assertViewHas(['stats', 'recentComplaints', 'tenant']);
    }

    public function test_tenant_can_view_own_complaints(): void
    {
        [$user, $tenant] = $this->tenantUser();
        Complaint::factory()->for($tenant)->for($tenant->unit)->create(['judul' => 'Keluhan Saya']);

        $response = $this->actingAs($user)->get(route('keluhan.index'));

        $response->assertOk();
        $response->assertViewIs('tenant.keluhan');
        $response->assertSee('Keluhan Saya');
    }

    public function test_tenant_can_create_complaint(): void
    {
        [$user, $tenant] = $this->tenantUser();

        $response = $this->actingAs($user)->post(route('tenant.keluhan.store'), [
            'judul' => 'AC rusak',
            'kategori' => 'AC & Sirkulasi',
            'prioritas' => 'Tinggi',
            'deskripsi' => 'AC tidak dingin.',
        ]);

        $response->assertRedirect(route('keluhan.index'));
        $this->assertDatabaseHas('complaints', [
            'tenant_id' => $tenant->id,
            'judul' => 'AC rusak',
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }

    public function test_tenant_can_update_own_pending_complaint(): void
    {
        [$user, $tenant] = $this->tenantUser();
        $complaint = Complaint::factory()->for($tenant)->for($tenant->unit)->create([
            'status' => ComplaintStatus::Menunggu->value,
        ]);

        $response = $this->actingAs($user)->put(route('tenant.keluhan.update', $complaint), [
            'judul' => 'Judul Baru',
            'kategori' => 'Plumbing',
            'prioritas' => 'Sedang',
            'deskripsi' => 'Deskripsi baru',
        ]);

        $response->assertRedirect(route('keluhan.index'));
        $this->assertDatabaseHas('complaints', ['id' => $complaint->id, 'judul' => 'Judul Baru']);
    }

    public function test_tenant_cannot_update_processed_complaint(): void
    {
        [$user, $tenant] = $this->tenantUser();
        $complaint = Complaint::factory()->for($tenant)->for($tenant->unit)->create([
            'status' => ComplaintStatus::Diproses->value,
        ]);

        $response = $this->actingAs($user)->put(route('tenant.keluhan.update', $complaint), [
            'judul' => 'Judul Baru',
            'kategori' => 'Plumbing',
            'prioritas' => 'Sedang',
            'deskripsi' => 'Deskripsi baru',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_tenant_can_delete_own_pending_complaint(): void
    {
        [$user, $tenant] = $this->tenantUser();
        $complaint = Complaint::factory()->for($tenant)->for($tenant->unit)->create([
            'status' => ComplaintStatus::Menunggu->value,
        ]);

        $response = $this->actingAs($user)->delete(route('keluhan.destroy', $complaint));

        $response->assertRedirect(route('keluhan.index'));
        $this->assertSoftDeleted('complaints', ['id' => $complaint->id]);
    }

    public function test_tenant_cannot_view_other_tenant_complaint(): void
    {
        [$user] = $this->tenantUser();
        $other = Tenant::factory()->create();
        $complaint = Complaint::factory()->for($other)->for($other->unit)->create();

        $response = $this->actingAs($user)->get(route('keluhan.show', $complaint));

        $response->assertForbidden();
    }
}
