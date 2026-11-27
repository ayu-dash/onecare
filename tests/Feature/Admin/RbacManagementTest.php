<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\Role;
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
        $permission = Permission::where('slug', 'complaints.manage')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('rbac.update', $role), [
            'permissions' => ['dashboard.view', 'tasks.update-status', 'complaints.manage'],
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
}
