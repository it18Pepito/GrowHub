<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_inserts_accounts_with_unit_organisasi_and_is_idempotent(): void
    {
        $this->seed(UserSeeder::class);

        $seededCount = User::count();
        $this->assertGreaterThanOrEqual(1, $seededCount);

        $admin = User::where('nip', '1000000001')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertNotEmpty($admin->unit_organisasi);
        $this->assertFalse($admin->must_change_password);

        // Modify points on an existing seeded user, re-run seeder, verify no duplicate or overwrite
        $target = User::where('nip', '!=', '1000000001')->first() ?? $admin;
        $target->update(['points' => 55]);
        $this->seed(UserSeeder::class);

        $this->assertSame($seededCount, User::count());
        $this->assertSame(55, $target->fresh()->points);
    }
}
