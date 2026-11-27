<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Technician;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    public function test_admin_can_view_rbac_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('rbac.index'));

        $response->assertOk();
        $response->assertViewIs('admin.rbac');
        $response->assertSee('Kelola RBAC');
        $response->assertSee('Admin');
    }

    public function test_admin_can_update_role_permissions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $role = Role::where('slug', 'teknisi')->firstOrFail();
        $permission = Permission::where('slug', 'complaints.view')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('rbac.update', $role), [
            'permissions' => ['dashboard.view', 'tasks.view', 'tasks.update-status', 'complaints.view'],
        ]);

        $response->assertRedirect(route('rbac.index'));
        $this->assertTrue($role->fresh()->permissions->contains('id', $permission->id));
    }

    public function test_non_admin_cannot_access_rbac(): void
    {
        $user = User::factory()->create(['role' => 'tenant']);

        $response = $this->actingAs($user)->get(route('rbac.index'));

        $response->assertForbidden();
    }

    public function test_non_admin_with_permission_can_access_rbac(): void
    {
        $user = User::factory()->create(['role' => 'tenant']);
        $role = Role::where('slug', 'tenant')->firstOrFail();
        $role->permissions()->sync(Permission::whereIn('slug', [
            'dashboard.view', 'complaints.view-own', 'complaints.create', 'rbac.view', 'rbac.update',
        ])->pluck('id'));

        $response = $this->actingAs($user->fresh())->get(route('rbac.index'));

        $response->assertOk();
        $response->assertViewIs('admin.rbac');
    }

    public function test_admin_permission_controls_admin_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $role = Role::where('slug', 'admin')->firstOrFail();

        $this->actingAs($admin)->get(route('tenant.index'))->assertOk();

        $role->permissions()->sync(Permission::whereIn('slug', [
            'dashboard.view', 'complaints.view', 'complaints.create', 'complaints.update', 'complaints.delete',
            'units.view', 'units.create', 'units.update', 'units.delete',
            'technicians.view', 'technicians.create', 'technicians.update', 'technicians.delete',
            'rbac.view', 'rbac.update',
        ])->pluck('id'));

        $this->actingAs($admin->fresh())->get(route('tenant.index'))->assertForbidden();
    }

    public function test_teknisi_permission_controls_task_routes(): void
    {
        $user = User::factory()->technician()->create();
        Technician::factory()->for($user)->create();
        $role = Role::where('slug', 'teknisi')->firstOrFail();

        $this->actingAs($user)->get(route('teknisi.tugas.index'))->assertOk();

        $role->permissions()->sync(Permission::where('slug', 'dashboard.view')->pluck('id'));

        $this->actingAs($user->fresh())->get(route('teknisi.tugas.index'))->assertForbidden();
    }

    public function test_tenant_permission_controls_complaint_routes(): void
    {
        $user = User::factory()->tenant()->create();
        $unit = Unit::factory()->create();
        Tenant::factory()->for($user)->for($unit)->create();
        $role = Role::where('slug', 'tenant')->firstOrFail();

        $this->actingAs($user)->get(route('keluhan.index'))->assertOk();

        $role->permissions()->sync(Permission::whereIn('slug', ['dashboard.view', 'complaints.create'])->pluck('id'));

        $this->actingAs($user->fresh())->get(route('keluhan.index'))->assertRedirect(route('keluhan.create'));
        $this->actingAs($user->fresh())->get(route('keluhan.create'))->assertOk();
    }

    public function test_tenant_create_permission_controls_store(): void
    {
        $user = User::factory()->tenant()->create();
        $unit = Unit::factory()->create();
        Tenant::factory()->for($user)->for($unit)->create();
        $role = Role::where('slug', 'tenant')->firstOrFail();

        $payload = [
            'judul' => 'Tes RBAC',
            'kategori' => 'Plumbing',
            'prioritas' => 'Sedang',
            'deskripsi' => 'Deskripsi',
        ];

        $this->actingAs($user)->post(route('keluhan.store'), $payload)->assertRedirect();

        $role->permissions()->sync(Permission::where('slug', 'complaints.view-own')->pluck('id'));

        $this->actingAs($user->fresh())->post(route('keluhan.store'), $payload)->assertForbidden();
    }

    public function test_dashboard_view_permission_is_enforced(): void
    {
        $user = User::factory()->technician()->create();
        Technician::factory()->for($user)->create();
        $role = Role::where('slug', 'teknisi')->firstOrFail();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $role->permissions()->sync(Permission::whereIn('slug', ['tasks.view', 'tasks.update-status'])->pluck('id'));

        $this->actingAs($user->fresh())->get(route('dashboard'))->assertRedirect(route('profile.index'));
    }

    public function test_complaint_create_only_user_can_access_create_page(): void
    {
        $user = User::factory()->create(['role' => 'teknisi']);
        Technician::factory()->for($user)->create();
        $role = Role::where('slug', 'teknisi')->firstOrFail();
        $role->permissions()->sync(Permission::whereIn('slug', ['dashboard.view', 'complaints.create', 'tasks.view', 'tasks.update-status'])->pluck('id'));

        $this->actingAs($user->fresh())->get(route('keluhan.index'))->assertRedirect(route('keluhan.create'));
        $this->actingAs($user->fresh())->get(route('keluhan.create'))->assertOk();
    }
}
