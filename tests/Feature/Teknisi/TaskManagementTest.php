<?php

namespace Tests\Feature\Teknisi;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    private function teknisiUser(): array
    {
        $user = User::factory()->technician()->create();
        $technician = Technician::factory()->for($user)->create();

        return [$user, $technician];
    }

    public function test_teknisi_can_view_dashboard(): void
    {
        [$user] = $this->teknisiUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('teknisi.dashboard');
        $response->assertViewHas(['stats', 'tugas', 'kinerja', 'technician']);
    }

    public function test_teknisi_can_view_assigned_tasks(): void
    {
        [$user, $technician] = $this->teknisiUser();
        Complaint::factory()->create(['technician_id' => $technician->id, 'judul' => 'Tugas Saya']);

        $response = $this->actingAs($user)->get(route('teknisi.tugas.index'));

        $response->assertOk();
        $response->assertViewIs('teknisi.tugas');
        $response->assertSee('Tugas Saya');
    }

    public function test_teknisi_can_view_task_detail(): void
    {
        [$user, $technician] = $this->teknisiUser();
        $complaint = Complaint::factory()->create(['technician_id' => $technician->id]);

        $response = $this->actingAs($user)->get(route('teknisi.tugas.show', $complaint));

        $response->assertOk();
        $response->assertViewIs('teknisi.tugas-detail');
    }

    public function test_teknisi_can_update_task_status(): void
    {
        [$user, $technician] = $this->teknisiUser();
        $complaint = Complaint::factory()->create([
            'technician_id' => $technician->id,
            'status' => ComplaintStatus::Ditugaskan->value,
        ]);

        $response = $this->actingAs($user)->put(route('teknisi.tugas.status', $complaint), [
            'status' => ComplaintStatus::Diproses->value,
            'catatan' => 'Sedang dicek',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => ComplaintStatus::Diproses->value,
        ]);
        $this->assertDatabaseHas('complaint_histories', [
            'complaint_id' => $complaint->id,
            'status' => ComplaintStatus::Diproses->value,
        ]);
    }

    public function test_teknisi_cannot_view_other_technician_task(): void
    {
        [$user] = $this->teknisiUser();
        $otherTech = Technician::factory()->create();
        $complaint = Complaint::factory()->create(['technician_id' => $otherTech->id]);

        $response = $this->actingAs($user)->get(route('teknisi.tugas.show', $complaint));

        $response->assertForbidden();
    }
}
