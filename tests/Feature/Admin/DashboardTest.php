<?php

namespace Tests\Feature\Admin;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        Complaint::factory()->create(['status' => ComplaintStatus::Selesai->value]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('stats');
        $response->assertViewHas('newComplaints');
        $response->assertViewHas('activities');
        $response->assertViewHas('resolution');
        $response->assertViewHas('complaintChart');
    }

    public function test_non_admin_gets_their_dashboard(): void
    {
        $tenant = User::factory()->tenant()->create();

        $response = $this->actingAs($tenant)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('tenant.dashboard');
    }
}
