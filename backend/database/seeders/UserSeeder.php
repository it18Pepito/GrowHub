<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Seeder khusus untuk insert akun user baru ke tabel `users`.
     *
     * Jalankan perintah berikut dari folder `backend`:
     *   php artisan db:seed --class=UserSeeder
     *
     * Catatan:
     * - `nip` wajib 9-10 digit angka (aturan validasi login).
     * - Jika `password` dikosongkan / null, password default otomatis sama dengan `nip`.
     * - `email` wajib unik (digunakan untuk pengiriman kode OTP ubah password).
     * - Aman dijalankan berulang kali (idempotent berdasarkan `nip`): user yang sudah ada tidak ditimpa.
     */
    public function run(): void
    {
        $accounts = [
            [
                'nip' => '1000000001',
                'name' => 'Administrator GrowHub',
                'email' => 'it18.pepito@rcoid.com',
                'role' => 'admin',
                'unit_organisasi' => 'Human Capital PT',
                'position' => 'HC System Administrator',
                'location' => 'Head Office',
                'must_change_password' => false,
            ],
            [
                'nip' => '1000000002',
                'name' => 'Rina Kartika',   
                'email' => '',
                'role' => 'reviewer',
                'unit_organisasi' => 'Human Capital PT',
                'position' => 'Learning & Development Lead',
                'location' => 'Head Office',
                'must_change_password' => true,
            ],
            [
                'nip' => '202301001',
                'name' => 'Andi Saputra',
                'email' => '',
                'role' => 'reviewer',
                'unit_organisasi' => 'IT Pepito',
                'position' => 'It Staff Development',
                'location' => 'Bali',
                'must_change_password' => true,
            ],
   
        ];

        $created = 0;
        $skipped = 0;

        foreach ($accounts as $account) {
            $nip = trim((string) ($account['nip'] ?? ''));

            if (! preg_match('/^\d{9,10}$/', $nip)) {
                $this->command?->warn("Skip NIP '{$nip}': harus terdiri dari 9-10 digit angka.");
                $skipped++;

                continue;
            }

            $existing = User::where('nip', $nip)->first();
            if ($existing) {
                $skipped++;

                continue;
            }

            $role = in_array($account['role'] ?? 'employee', ['employee', 'reviewer', 'admin'], true)
                ? $account['role']
                : 'employee';

            $rawEmail = trim((string) ($account['email'] ?? ''));
            $email = $rawEmail !== '' ? $this->resolveUniqueEmail($nip, $rawEmail) : null;
            $plainPassword = ! empty($account['password']) ? (string) $account['password'] : $nip;

            User::create([
                'nip' => $nip,
                'name' => $account['name'],
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => $role,
                'unit_organisasi' => $account['unit_organisasi'] ?? null,
                'position' => $account['position'] ?? 'Team Member',
                'location' => $account['location'] ?? null,
                'bio' => $account['bio'] ?? 'Bertumbuh bersama, berbagi untuk kemajuan.',
                'points' => (int) ($account['points'] ?? 0),
                'is_active' => $account['is_active'] ?? true,
                'must_change_password' => $account['must_change_password'] ?? ($role !== 'admin'),
            ]);

            $created++;
        }

        $this->command?->info("UserSeeder selesai: {$created} user ditambahkan, {$skipped} dilewati (sudah ada / tidak valid).");
    }

    private function resolveUniqueEmail(string $nip, string $preferredEmail): ?string
    {
        if ($preferredEmail === '' || ! str_contains($preferredEmail, '@')) {
            return null;
        }

        $emailInUse = User::where('email', $preferredEmail)
            ->where('nip', '!=', $nip)
            ->exists();

        if (! $emailInUse) {
            return $preferredEmail;
        }

        [$local, $domain] = explode('@', $preferredEmail, 2);

        return "{$local}+{$nip}@{$domain}";
    }
}
