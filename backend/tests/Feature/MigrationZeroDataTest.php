<?php

namespace Tests\Feature;

use App\Models\EthicsPolicy;
use App\Models\HelperContact;
use App\Models\LevelRule;
use App\Models\MailSetting;
use App\Models\PointRule;
use App\Models\RankSetting;
use App\Models\User;
use Database\Seeders\SystemConfigSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MigrationZeroDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_migrations_do_not_insert_any_rows_and_system_config_seeder_populates_defaults(): void
    {
        $this->assertSame(0, User::count());
        $this->assertSame(0, PointRule::count());
        $this->assertSame(0, LevelRule::count());
        $this->assertSame(0, RankSetting::count());
        $this->assertSame(0, EthicsPolicy::count());
        $this->assertSame(0, HelperContact::count());
        $this->assertSame(0, MailSetting::count());

        $this->seed(SystemConfigSeeder::class);

        $this->assertSame(12, PointRule::count());
        $this->assertSame(8, LevelRule::count());
        $this->assertSame(6, RankSetting::count());
        $this->assertSame(5, EthicsPolicy::count());
        $this->assertSame(3, HelperContact::count());
        $this->assertSame(1, MailSetting::count());

        // Idempotent re-run
        $this->seed(SystemConfigSeeder::class);
        $this->assertSame(6, RankSetting::count());
        $this->assertSame(12, PointRule::count());
    }
}
