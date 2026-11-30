<?php

namespace Tests\Unit;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Technician;
use App\Models\User;
use App\Services\Admin\ComplaintService;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ComplaintServiceTest extends TestCase
{
    public function test_assign_sets_status_priority_and_creates_history(): void
    {
        $admin = User::factory()->admin()->create();
        $complaint = Complaint::factory()->create(['kategori' => 'Kelistrikan', 'status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->tersedia()->create(['keahlian' => 'Kelistrikan']);

        $service = new ComplaintService;
        $updated = $service->assign($complaint, $technician->id, 'tinggi', $admin);

        $this->assertSame(ComplaintStatus::Ditugaskan, $updated->status);
        $this->assertSame(ComplaintPriority::Tinggi, $updated->prioritas);
        $this->assertSame($technician->id, $updated->technician_id);
        $this->assertDatabaseHas('complaint_histories', [
            'complaint_id' => $complaint->id,
            'status' => ComplaintStatus::Ditugaskan->value,
        ]);
    }

    public function test_assign_rejects_nonaktif_technician(): void
    {
        $admin = User::factory()->admin()->create();
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->nonaktif()->create();

        $service = new ComplaintService;

        $this->expectException(HttpException::class);
        $service->assign($complaint, $technician->id, 'tinggi', $admin);
    }

    public function test_assign_rejects_technician_with_inactive_user(): void
    {
        $admin = User::factory()->admin()->create();
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->tersedia()->create();
        $technician->user->update(['is_active' => false]);

        $service = new ComplaintService;

        $this->expectException(HttpException::class);
        $service->assign($complaint, $technician->id, 'tinggi', $admin);
    }

    public function test_reject_sets_status_and_creates_history(): void
    {
        $admin = User::factory()->admin()->create();
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);

        $service = new ComplaintService;
        $updated = $service->reject($complaint, 'Data kurang', $admin);

        $this->assertSame(ComplaintStatus::Ditolak, $updated->status);
        $this->assertDatabaseHas('complaint_histories', [
            'complaint_id' => $complaint->id,
            'status' => ComplaintStatus::Ditolak->value,
            'keterangan' => 'Data kurang',
        ]);
    }

    public function test_assign_rejects_inactive_technician(): void
    {
        $admin = User::factory()->admin()->create();
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->nonaktif()->create();

        $service = new ComplaintService;

        $this->expectException(HttpException::class);
        $service->assign($complaint, $technician->id, 'tinggi', $admin);
    }
}
