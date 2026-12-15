<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminUserUnitOrganisasiTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::create([
            'nip' => '1000000001',
            'name' => 'Admin GrowHub',
            'email' => 'admin.unit@growhub.co.id',
            'password' => Hash::make('1000000001'),
            'role' => 'admin',
            'unit_organisasi' => 'Human Capital',
            'position' => 'System Admin',
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    public function test_admin_can_create_update_and_filter_users_by_unit_organisasi(): void
    {
        $admin = $this->makeAdmin();
        Sanctum::actingAs($admin);

        // Create user with custom unit_organisasi text input
        $createRes = $this->postJson('/api/admin/users', [
            'nip' => '202612001',
            'name' => 'Kadek Wirawan',
            'email' => 'kadek.wirawan@growhub.co.id',
            'role' => 'employee',
            'unit_organisasi' => 'Divisi Digital & IT Bali',
            'position' => 'Staff IT',
            'location' => 'Denpasar',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('user.unit_organisasi', 'Divisi Digital & IT Bali');

        $createdId = $createRes->json('user.id');
        $this->assertDatabaseHas('users', [
            'id' => $createdId,
            'unit_organisasi' => 'Divisi Digital & IT Bali',
        ]);

        // Update user unit_organisasi
        $updateRes = $this->putJson("/api/admin/users/{$createdId}", [
            'name' => 'Kadek Wirawan',
            'email' => 'kadek.wirawan@growhub.co.id',
            'role' => 'employee',
            'unit_organisasi' => 'Operasional Area Bali',
            'position' => 'Supervisor IT',
            'location' => 'Denpasar',
        ]);

        $updateRes->assertOk()
            ->assertJsonPath('user.unit_organisasi', 'Operasional Area Bali');

        // Filter directory by unit_organisasi
        $listRes = $this->getJson('/api/admin/users?unit_organisasi='.urlencode('Operasional Area Bali'));
        $listRes->assertOk()
            ->assertJsonCount(1, 'users.data')
            ->assertJsonPath('users.data.0.name', 'Kadek Wirawan')
            ->assertJsonPath('users.data.0.unit_organisasi', 'Operasional Area Bali');

        $this->assertContains('Operasional Area Bali', $listRes->json('unit_organisasi_options'));
    }
}
