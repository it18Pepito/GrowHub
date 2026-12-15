<?php

namespace Database\Seeders;

use App\Models\EthicsPolicy;
use App\Models\HelperContact;
use App\Models\LevelRule;
use App\Models\MailSetting;
use App\Models\PointRule;
use App\Models\RankSetting;
use Illuminate\Database\Seeder;

class SystemConfigSeeder extends Seeder
{
    /**
     * Seeder untuk mengisi konfigurasi bawaan sistem:
     * - point_rules
     * - level_rules
     * - rank_settings
     * - ethics_policies
     * - helper_contacts
     * - mail_settings
     *
     * Jalankan perintah berikut dari folder `backend`:
     *   php artisan db:seed --class=SystemConfigSeeder
     */
    public function run(): void
    {
        $this->seedPointRules();
        $this->seedLevelRules();
        $this->seedRankSettings();
        $this->seedEthicsPolicies();
        $this->seedHelperContacts();
        $this->seedMailSettings();
    }

    private function seedPointRules(): void
    {
        $defaultRules = [
            [
                'action' => 'daily_login',
                'name' => 'Login Harian (Streak)',
                'description' => 'Poin apresiasi untuk aktivitas login pertama karyawan setiap harinya guna memicu daily streak.',
                'category' => 'general',
                'points' => 2,
                'daily_cap' => 1,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'action' => 'content_submitted',
                'name' => 'Mengunggah Konten (Draf/Review)',
                'description' => 'Poin yang diperoleh karyawan saat mengajukan draf artikel atau ide untuk ditinjau reviewer.',
                'category' => 'content',
                'points' => 5,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'action' => 'content_published',
                'name' => 'Konten Disetujui Reviewer',
                'description' => 'Bonus poin besar bagi penulis saat konten yang diajukan disetujui dan dipublikasikan di feed.',
                'category' => 'content',
                'points' => 25,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'action' => 'content_viewed',
                'name' => 'Membaca Konten',
                'description' => 'Poin penghargaan bagi karyawan yang membaca dan mempelajari artikel knowledge sharing karyawan lain.',
                'category' => 'content',
                'points' => 1,
                'daily_cap' => 10,
                'is_active' => false,
                'sort_order' => 4,
            ],
            [
                'action' => 'like_received',
                'name' => 'Konten Menerima Like',
                'description' => 'Poin yang didapatkan oleh penulis saat kontennya diapresiasi (disukai) oleh rekan kerja.',
                'category' => 'social',
                'points' => 2,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'action' => 'comment_given',
                'name' => 'Memberi Komentar Berfaedah',
                'description' => 'Poin partisipasi aktif dalam berdiskusi dan memberikan feedback di kolom komentar.',
                'category' => 'social',
                'points' => 1,
                'daily_cap' => 10,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'action' => 'comment_received',
                'name' => 'Konten Menerima Komentar',
                'description' => 'Poin bagi pembuat postingan saat kontennya berhasil memancing interaksi dan diskusi rekan kerja.',
                'category' => 'social',
                'points' => 3,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'action' => 'share_given',
                'name' => 'Membagikan Konten (Share)',
                'description' => 'Poin bagi pengguna yang membagikan tautan postingan bermanfaat ke rekan kerja.',
                'category' => 'social',
                'points' => 1,
                'daily_cap' => 10,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'action' => 'share_received',
                'name' => 'Konten Dibagikan Orang Lain',
                'description' => 'Poin bagi penulis jika kontennya dianggap sangat bermanfaat hingga dibagikan oleh rekan kerja.',
                'category' => 'social',
                'points' => 2,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'action' => 'save_received',
                'name' => 'Konten Disimpan / Bookmark',
                'description' => 'Poin bagi penulis ketika artikelnya disimpan ke daftar bacaan pribadi rekan kerja.',
                'category' => 'social',
                'points' => 2,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'action' => 'review_done',
                'name' => 'Menyelesaikan Review Konten',
                'description' => 'Poin apresiasi bagi reviewer/admin yang aktif mengevaluasi antrean konten.',
                'category' => 'review',
                'points' => 3,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'action' => 'course_completed',
                'name' => 'Menyelesaikan Modul Kursus',
                'description' => 'Poin kelulusan materi mandiri di Learning Center.',
                'category' => 'learning',
                'points' => 15,
                'daily_cap' => null,
                'is_active' => true,
                'sort_order' => 12,
            ],
        ];

        foreach ($defaultRules as $rule) {
            PointRule::firstOrCreate(
                ['action' => $rule['action']],
                $rule
            );
        }
    }

    private function seedLevelRules(): void
    {
        if (LevelRule::count() > 0) {
            return;
        }

        $defaultLevels = [
            [
                'level' => 1,
                'name' => 'Seedling',
                'min_points' => 0,
                'description' => 'Tingkat pemula untuk karyawan yang baru memulai perjalanan pengetahuan di GrowHub.',
                'badge_icon' => 'sprout',
                'badge_color' => '#10b981',
                'is_active' => true,
            ],
            [
                'level' => 2,
                'name' => 'Sprout',
                'min_points' => 100,
                'description' => 'Mulai aktif membaca dan berbagi ide pertama di platform.',
                'badge_icon' => 'leaf',
                'badge_color' => '#059669',
                'is_active' => true,
            ],
            [
                'level' => 3,
                'name' => 'Sapling',
                'min_points' => 250,
                'description' => 'Membangun kebiasaan berbagi pengetahuan dan berdiskusi dengan rekan kerja.',
                'badge_icon' => 'tree',
                'badge_color' => '#0d9488',
                'is_active' => true,
            ],
            [
                'level' => 4,
                'name' => 'Grower',
                'min_points' => 500,
                'description' => 'Kontributor reguler yang konsisten membagikan wawasan berkualitas.',
                'badge_icon' => 'flame',
                'badge_color' => '#3b82f6',
                'is_active' => true,
            ],
            [
                'level' => 5,
                'name' => 'Cultivator',
                'min_points' => 900,
                'description' => 'Penggerak komunitas pengetahuan yang aktif memberi solusi.',
                'badge_icon' => 'award',
                'badge_color' => '#6366f1',
                'is_active' => true,
            ],
            [
                'level' => 6,
                'name' => 'Harvester',
                'min_points' => 1400,
                'description' => 'Ahli operasional yang karyanya banyak diapresiasi dan disimpan.',
                'badge_icon' => 'star',
                'badge_color' => '#8b5cf6',
                'is_active' => true,
            ],
            [
                'level' => 7,
                'name' => 'Mentor',
                'min_points' => 2000,
                'description' => 'Teladan inspiratif dan mentor bagi karyawan lain di seluruh cabang.',
                'badge_icon' => 'sparkles',
                'badge_color' => '#ec4899',
                'is_active' => true,
            ],
            [
                'level' => 8,
                'name' => 'Evergreen',
                'min_points' => 3000,
                'description' => 'Tingkat penguasaan tertinggi, pilar utama ekosistem pengetahuan GrowHub.',
                'badge_icon' => 'crown',
                'badge_color' => '#f59e0b',
                'is_active' => true,
            ],
        ];

        foreach ($defaultLevels as $level) {
            LevelRule::create($level);
        }
    }

    private function seedRankSettings(): void
    {
        $defaults = [
            [
                'key' => 'leaderboard_limit',
                'label' => 'Batas Top Leaderboard',
                'value' => '50',
                'type' => 'integer',
                'description' => 'Jumlah maksimal peringkat karyawan teratas yang diambil dan ditampilkan pada tabel Leaderboard utama.',
                'options' => [10, 20, 25, 50, 100],
            ],
            [
                'key' => 'home_widget_limit',
                'label' => 'Batas Top Widget Beranda',
                'value' => '5',
                'type' => 'integer',
                'description' => 'Jumlah peringkat karyawan teratas mingguan yang ditampilkan pada widget ringkasan di halaman Beranda.',
                'options' => [3, 5, 10],
            ],
            [
                'key' => 'show_podium',
                'label' => 'Tampilkan Podium Top 3',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Menampilkan visual panggung podium medali Emas (#1), Perak (#2), dan Perunggu (#3) di atas tabel Leaderboard.',
                'options' => null,
            ],
            [
                'key' => 'show_my_rank_outside',
                'label' => 'Tampilkan Posisi Saya di Luar Top Limit',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Tetap menampilkan nomor peringkat aktual pengguna pada kartu sticky bawah meskipun karyawan belum masuk ke dalam kuota Top X.',
                'options' => null,
            ],
            [
                'key' => 'reset_frequency',
                'label' => 'Jadwal / Siklus Reset Leaderboard',
                'value' => 'never',
                'type' => 'string',
                'description' => 'Frekuensi otomatis reset peringkat pada Leaderboard: never (tidak pernah reset / sepanjang waktu), weekly (mingguan), monthly (bulanan), quarterly (triwulan), atau yearly (tahunan).',
                'options' => ['never', 'weekly', 'monthly', 'quarterly', 'yearly'],
            ],
            [
                'key' => 'last_reset_at',
                'label' => 'Waktu Reset Terakhir',
                'value' => '',
                'type' => 'string',
                'description' => 'Pencatatan tanggal dan waktu saat Leaderboard terakhir kali direset secara manual atau otomatis.',
                'options' => null,
            ],
        ];

        foreach ($defaults as $setting) {
            RankSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    private function seedEthicsPolicies(): void
    {
        if (EthicsPolicy::count() > 0) {
            return;
        }

        foreach (EthicsPolicy::defaultPolicies() as $policy) {
            EthicsPolicy::create($policy);
        }
    }

    private function seedHelperContacts(): void
    {
        if (HelperContact::count() > 0) {
            return;
        }

        foreach (HelperContact::defaultContacts() as $contact) {
            HelperContact::create($contact);
        }
    }

    private function seedMailSettings(): void
    {
        if (MailSetting::count() > 0) {
            return;
        }

        MailSetting::current();
    }
}
