<?php

namespace Tests\Feature\Admin;

use App\Enums\TechnicianStatus;
use App\Models\Technician;
use App\Models\User;
use Tests\TestCase;

class TechnicianManagementTest extends TestCase
{
    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_technician_index(): void
    {
        Technician::factory()->count(2)->create();

        $response = $this->actingAs($this->admin())->get(route('teknisi.index'));

        $response->assertOk();
        $response->assertViewIs('admin.teknisi');
    }

    public function test_admin_can_create_technician(): void
    {
        $response = $this->actingAs($this->admin())->post(route('teknisi.store'), [
            'nama' => 'Budi Teknisi',
            'email' => 'budi@onecare.test',
            'hp' => '08123456789',
            'keahlian' => 'Kelistrikan',
            'status' => TechnicianStatus::Tersedia->value,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('teknisi.index'));
        $this->assertDatabaseHas('users', ['email' => 'budi@onecare.test', 'role' => 'teknisi']);
        $this->assertDatabaseHas('technicians', ['keahlian' => 'Kelistrikan', 'status' => TechnicianStatus::Tersedia->value]);
    }

    public function test_admin_cannot_create_technician_with_noncanonical_keahlian(): void
    {
        $response = $this->actingAs($this->admin())->post(route('teknisi.store'), [
            'nama' => 'Budi Teknisi',
            'email' => 'budi2@onecare.test',
            'hp' => '08123456789',
            'keahlian' => 'AC & Pendingin',
            'status' => TechnicianStatus::Tersedia->value,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['keahlian']);
        $this->assertDatabaseMissing('technicians', ['keahlian' => 'AC & Pendingin']);
    }

    public function test_admin_can_update_technician(): void
    {
        $technician = Technician::factory()->create(['status' => TechnicianStatus::Tersedia->value]);

        $response = $this->actingAs($this->admin())->put(route('teknisi.update', $technician), [
            'nama' => 'Nama Baru',
            'email' => $technician->user->email,
            'hp' => '08999999999',
            'keahlian' => 'AC & Sirkulasi',
            'status' => TechnicianStatus::Bertugas->value,
        ]);

        $response->assertRedirect(route('teknisi.index'));
        $this->assertDatabaseHas('technicians', ['id' => $technician->id, 'status' => TechnicianStatus::Bertugas->value]);
        $this->assertDatabaseHas('users', ['id' => $technician->user_id, 'name' => 'Nama Baru']);
    }

    public function test_admin_can_delete_technician(): void
    {
        $technician = Technician::factory()->create();

        $response = $this->actingAs($this->admin())->delete(route('teknisi.destroy', $technician));

        $response->assertRedirect(route('teknisi.index'));
        $this->assertSoftDeleted('technicians', ['id' => $technician->id]);
    }

    public function test_technician_store_requires_password(): void
    {
        $response = $this->actingAs($this->admin())->post(route('teknisi.store'), [
            'nama' => 'No Pass',
            'email' => 'nopass@onecare.test',
            'hp' => '08123',
            'keahlian' => 'Kelistrikan',
            'status' => TechnicianStatus::Tersedia->value,
        ]);

        $response->assertSessionHasErrors(['password']);
    }
}
