<?php

namespace Tests\Feature\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Technician;
use App\Models\User;
use Tests\TestCase;

class ComplaintManagementTest extends TestCase
{
    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_complaint_index(): void
    {
        Complaint::factory()->count(2)->create();

        $response = $this->actingAs($this->admin())->get(route('keluhan.index'));

        $response->assertOk();
        $response->assertViewIs('admin.keluhan');
    }

    public function test_admin_can_view_complaint_detail(): void
    {
        $complaint = Complaint::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('keluhan.show', $complaint));

        $response->assertOk();
        $response->assertViewIs('admin.keluhan-detail');
        $response->assertViewHas('complaint');
    }

    public function test_keluhan_detail_only_lists_technicians_matching_complaint_category(): void
    {
        $complaint = Complaint::factory()->create([
            'kategori' => 'Kelistrikan',
            'status' => ComplaintStatus::Menunggu->value,
        ]);
        $matching = Technician::factory()->tersedia()->create(['keahlian' => 'Kelistrikan']);
        $matching->user->update(['name' => 'Teknisi Listrik']);
        $nonMatching = Technician::factory()->tersedia()->create(['keahlian' => 'Plumbing & Sanitasi']);
        $nonMatching->user->update(['name' => 'Teknisi Plumbing']);

        $response = $this->actingAs($this->admin())->get(route('keluhan.show', $complaint));

        $response->assertOk();
        $response->assertViewHas('technicians', function ($technicians) use ($matching, $nonMatching) {
            return $technicians->contains('id', $matching->id)
                && ! $technicians->contains('id', $nonMatching->id);
        });
        $response->assertSee('Teknisi Listrik');
        $response->assertDontSee('Teknisi Plumbing');
    }

    public function test_ac_sirkulasi_category_lists_ac_technician(): void
    {
        $complaint = Complaint::factory()->create([
            'kategori' => 'AC & Sirkulasi',
            'status' => ComplaintStatus::Menunggu->value,
        ]);
        $matching = Technician::factory()->tersedia()->create(['keahlian' => 'AC & Sirkulasi']);
        $matching->user->update(['name' => 'Teknisi AC']);

        $response = $this->actingAs($this->admin())->get(route('keluhan.show', $complaint));

        $response->assertOk();
        $response->assertViewHas('technicians', fn ($technicians) => $technicians->contains('id', $matching->id));
        $response->assertSee('Teknisi AC');
    }

    public function test_admin_cannot_assign_technician_with_mismatched_keahlian(): void
    {
        $complaint = Complaint::factory()->create([
            'kategori' => 'Kelistrikan',
            'status' => ComplaintStatus::Menunggu->value,
        ]);
        $technician = Technician::factory()->tersedia()->create(['keahlian' => 'Plumbing']);

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHasErrors(['technician_id']);
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => null,
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }

    public function test_admin_can_assign_technician(): void
    {
        $complaint = Complaint::factory()->create(['kategori' => 'Kelistrikan', 'status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->tersedia()->create(['keahlian' => 'Kelistrikan']);

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertRedirect(route('keluhan.show', $complaint));
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => $technician->id,
            'status' => ComplaintStatus::Ditugaskan->value,
            'prioritas' => ComplaintPriority::Tinggi->value,
        ]);
        $this->assertDatabaseHas('complaint_histories', [
            'complaint_id' => $complaint->id,
            'status' => ComplaintStatus::Ditugaskan->value,
        ]);
    }

    public function test_admin_can_reject_complaint(): void
    {
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);

        $response = $this->actingAs($this->admin())->post(route('keluhan.reject', $complaint), [
            'alasan' => 'Informasi tidak lengkap',
        ]);

        $response->assertRedirect(route('keluhan.show', $complaint));
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => ComplaintStatus::Ditolak->value,
        ]);
        $this->assertDatabaseHas('complaint_histories', [
            'complaint_id' => $complaint->id,
            'status' => ComplaintStatus::Ditolak->value,
        ]);
    }

    public function test_admin_can_delete_complaint(): void
    {
        $complaint = Complaint::factory()->create();

        $response = $this->actingAs($this->admin())->delete(route('keluhan.destroy', $complaint));

        $response->assertRedirect(route('keluhan.index'));
        $this->assertSoftDeleted('complaints', ['id' => $complaint->id]);
    }

    public function test_non_admin_cannot_assign_complaint(): void
    {
        $complaint = Complaint::factory()->create();
        $technician = Technician::factory()->create();
        $tenantUser = User::factory()->tenant()->create();

        $response = $this->actingAs($tenantUser)->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertForbidden();
    }

    public function test_admin_cannot_assign_nonaktif_technician(): void
    {
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->nonaktif()->create();

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHasErrors(['technician_id']);
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => null,
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }

    public function test_admin_cannot_assign_technician_with_inactive_user(): void
    {
        $complaint = Complaint::factory()->create(['kategori' => 'Kelistrikan', 'status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->tersedia()->create(['keahlian' => 'Kelistrikan']);
        $technician->user->update(['is_active' => false]);

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHas('error', 'Teknisi nonaktif tidak dapat ditugaskan.');
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => null,
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }

    public function test_admin_cannot_assign_soft_deleted_technician(): void
    {
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        $technician = Technician::factory()->tersedia()->create();
        $technician->delete();

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => $technician->id,
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHasErrors(['technician_id']);
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => null,
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }

    public function test_admin_cannot_assign_unknown_technician(): void
    {
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);

        $response = $this->actingAs($this->admin())->post(route('keluhan.assign', $complaint), [
            'technician_id' => 999999,
            'prioritas' => 'tinggi',
        ]);

        $response->assertSessionHasErrors(['technician_id']);
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'technician_id' => null,
            'status' => ComplaintStatus::Menunggu->value,
        ]);
    }
}
