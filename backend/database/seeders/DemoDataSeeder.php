<?php

namespace Database\Seeders;

use App\Enums\MemberStatus;
use App\Enums\ProfileVisibility;
use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use App\Models\Experience;
use App\Models\Interest;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectFavorite;
use App\Models\ProjectMember;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedProjects();
        $this->seedFavorites();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'username' => 'yanto',
                'name' => 'Yanto Kopling',
                'email' => 'yanto@kolaboo.test',
                'headline' => 'Data Analyst',
                'bio' => 'Mahasiswa Sistem Informasi yang suka mengolah data menjadi insight yang bisa dipakai tim.',
                'skills' => ['python' => 5, 'sql' => 4, 'pandas' => 5, 'data-visualization' => 4, 'machine-learning' => 3, 'problem-solving' => 4, 'communication' => 3],
                'interests' => ['data-science', 'business-digital', 'open-source'],
                'experiences' => [
                    ['title' => 'Dashboard Analitik Penjualan', 'role' => 'data-analyst', 'year' => 2025, 'description' => 'Membangun dashboard penjualan dan metrik retensi.', 'skills' => ['python', 'sql', 'data-visualization']],
                    ['title' => 'Prediksi Churn Pelanggan', 'role' => 'data-analyst', 'year' => 2024, 'description' => 'Membuat model prediksi churn sederhana dan laporan evaluasi.', 'skills' => ['python', 'machine-learning']],
                ],
                'portfolios' => [
                    ['title' => 'Dashboard Penjualan UMKM', 'role' => 'data-analyst', 'url' => 'https://github.com/yanto/dashboard-umkm', 'description' => 'Dashboard interaktif untuk memantau penjualan UMKM.'],
                    ['title' => 'Notebook Analisis Churn', 'role' => 'data-analyst', 'url' => 'https://github.com/yanto/churn-analysis', 'description' => 'Analisis data pelanggan dan evaluasi model churn.'],
                ],
            ],
            [
                'username' => 'shafa',
                'name' => 'Shafa Elvaretta',
                'email' => 'shafa@kolaboo.test',
                'headline' => 'Project Manager',
                'bio' => 'Suka menyusun rencana kerja dan menjaga tim tetap fokus.',
                'skills' => ['project-management' => 5, 'communication' => 5, 'problem-solving' => 4, 'figma' => 2],
                'interests' => ['project-management', 'business-digital', 'open-source'],
                'experiences' => [
                    ['title' => 'Marketplace UMKM', 'role' => 'project-manager', 'year' => 2025, 'description' => 'Memimpin perencanaan produk dan koordinasi tim lintas peran.', 'skills' => ['project-management', 'communication']],
                ],
                'portfolios' => [
                    ['title' => 'Rencana Proyek Marketplace UMKM', 'role' => 'project-manager', 'url' => 'https://github.com/shafa/marketplace-plan', 'description' => 'Dokumen perencanaan dan pembagian peran proyek.'],
                ],
            ],
            [
                'username' => 'rafi',
                'name' => 'Rafi Pratama',
                'email' => 'rafi@kolaboo.test',
                'headline' => 'Project Manager & Data Enthusiast',
                'bio' => 'Tertarik pada proyek data yang berdampak langsung ke masyarakat.',
                'skills' => ['project-management' => 4, 'python' => 4, 'sql' => 4, 'data-visualization' => 4],
                'interests' => ['data-science', 'health-tech', 'open-source'],
                'experiences' => [
                    ['title' => 'Dashboard Banjir Kota', 'role' => 'project-manager', 'year' => 2025, 'description' => 'Mengelola proyek dashboard pemantauan banjir.', 'skills' => ['project-management', 'data-visualization']],
                ],
                'portfolios' => [
                    ['title' => 'Dashboard Banjir Kota', 'role' => 'project-manager', 'url' => 'https://github.com/rafi/dashboard-banjir', 'description' => 'Dashboard pemantauan tinggi muka air dan curah hujan.'],
                ],
            ],
            [
                'username' => 'laras',
                'name' => 'Laras Widya',
                'email' => 'laras@kolaboo.test',
                'headline' => 'UI/UX Designer',
                'bio' => 'Merancang pengalaman belajar yang ramah untuk anak dan guru.',
                'skills' => ['ui-ux-design' => 5, 'figma' => 5, 'communication' => 4, 'frontend-development' => 3],
                'interests' => ['ui-ux', 'education-tech', 'frontend-development'],
                'experiences' => [
                    ['title' => 'Aplikasi Belajar Anak', 'role' => 'ui-ux-designer', 'year' => 2025, 'description' => 'Merancang alur kuis adaptif dan tampilan aplikasi anak.', 'skills' => ['ui-ux-design', 'figma']],
                ],
                'portfolios' => [
                    ['title' => 'Case Study Aplikasi Belajar Anak', 'role' => 'ui-ux-designer', 'url' => 'https://figma.com/file/laras-belajar', 'description' => 'Wireframe, prototipe, dan usability test.'],
                ],
            ],
            [
                'username' => 'dimas',
                'name' => 'Dimas Saputra',
                'email' => 'dimas@kolaboo.test',
                'headline' => 'Backend Developer',
                'bio' => 'Membangun API dan logika bisnis yang rapi serta mudah dirawat.',
                'skills' => ['project-management' => 4, 'backend-development' => 4, 'laravel' => 4, 'sql' => 4],
                'interests' => ['backend-development', 'business-digital', 'open-source'],
                'experiences' => [
                    ['title' => 'Prediksi Stok Toko', 'role' => 'project-manager', 'year' => 2025, 'description' => 'Mengoordinasikan pengembangan model dan API prediksi stok.', 'skills' => ['project-management', 'backend-development']],
                ],
                'portfolios' => [
                    ['title' => 'API Prediksi Stok', 'role' => 'backend-developer', 'url' => 'https://github.com/dimas/stok-api', 'description' => 'API prediksi kebutuhan stok toko kelontong.'],
                ],
            ],
            [
                'username' => 'citra',
                'name' => 'Citra Lestari',
                'email' => 'citra@kolaboo.test',
                'headline' => 'UI/UX Designer',
                'bio' => 'Fokus pada desain antarmuka yang sederhana dan mudah dipakai.',
                'skills' => ['ui-ux-design' => 5, 'figma' => 5, 'frontend-development' => 3],
                'interests' => ['ui-ux', 'frontend-development'],
                'experiences' => [
                    ['title' => 'Marketplace UMKM', 'role' => 'ui-ux-designer', 'year' => 2025, 'description' => 'Merancang katalog, keranjang, dan alur checkout.', 'skills' => ['ui-ux-design', 'figma']],
                ],
                'portfolios' => [
                    ['title' => 'Marketplace UMKM UI Kit', 'role' => 'ui-ux-designer', 'url' => 'https://figma.com/file/citra-umkm', 'description' => 'Komponen dan prototipe marketplace.'],
                ],
            ],
            [
                'username' => 'budi',
                'name' => 'Budi Santoso',
                'email' => 'budi@kolaboo.test',
                'headline' => 'Frontend Developer',
                'bio' => 'Menyukai detail interaksi dan performa halaman web.',
                'skills' => ['frontend-development' => 5, 'javascript' => 5, 'git' => 4, 'figma' => 3],
                'interests' => ['frontend-development', 'open-source'],
                'experiences' => [
                    ['title' => 'Marketplace UMKM', 'role' => 'frontend-developer', 'year' => 2025, 'description' => 'Membangun halaman katalog dan alur pemesanan.', 'skills' => ['frontend-development', 'javascript']],
                ],
                'portfolios' => [
                    ['title' => 'Marketplace UMKM Frontend', 'role' => 'frontend-developer', 'url' => 'https://github.com/budi/umkm-frontend', 'description' => 'Implementasi antarmuka marketplace responsif.'],
                ],
            ],
            [
                'username' => 'cherry',
                'name' => 'Cherry Jessica',
                'email' => 'cherry@kolaboo.test',
                'headline' => 'Backend Developer',
                'bio' => 'Suka merancang API dan skema database yang konsisten.',
                'skills' => ['backend-development' => 5, 'laravel' => 5, 'sql' => 5, 'rest-api' => 4, 'git' => 4],
                'interests' => ['backend-development', 'open-source'],
                'experiences' => [
                    ['title' => 'Marketplace UMKM', 'role' => 'backend-developer', 'year' => 2025, 'description' => 'Membangun API produk, pesanan, dan pembayaran sederhana.', 'skills' => ['backend-development', 'laravel', 'sql']],
                ],
                'portfolios' => [
                    ['title' => 'Marketplace UMKM API', 'role' => 'backend-developer', 'url' => 'https://github.com/cherry/umkm-api', 'description' => 'API produk dan pesanan marketplace.'],
                ],
            ],
            [
                'username' => 'dinda',
                'name' => 'Dinda Ayu',
                'email' => 'dinda@kolaboo.test',
                'headline' => 'Frontend Developer',
                'bio' => 'Tertarik membuat visualisasi data yang mudah dipahami.',
                'skills' => ['frontend-development' => 4, 'javascript' => 4, 'figma' => 3],
                'interests' => ['frontend-development', 'data-science'],
                'experiences' => [
                    ['title' => 'Dashboard Banjir Kota', 'role' => 'frontend-developer', 'year' => 2025, 'description' => 'Membangun tampilan peta dan grafik pemantauan banjir.', 'skills' => ['frontend-development', 'javascript']],
                ],
                'portfolios' => [
                    ['title' => 'Dashboard Banjir Frontend', 'role' => 'frontend-developer', 'url' => 'https://github.com/dinda/banjir-frontend', 'description' => 'Antarmuka peta dan grafik dashboard banjir.'],
                ],
            ],
            [
                'username' => 'gilang',
                'name' => 'Gilang Ramadhan',
                'email' => 'gilang@kolaboo.test',
                'headline' => 'Frontend Developer',
                'bio' => 'Membangun antarmuka belajar yang menyenangkan untuk anak.',
                'skills' => ['frontend-development' => 4, 'javascript' => 4],
                'interests' => ['frontend-development', 'education-tech'],
                'experiences' => [
                    ['title' => 'Aplikasi Belajar Anak', 'role' => 'frontend-developer', 'year' => 2025, 'description' => 'Membangun halaman kuis dan progres belajar.', 'skills' => ['frontend-development', 'javascript']],
                ],
                'portfolios' => [
                    ['title' => 'Aplikasi Belajar Anak Frontend', 'role' => 'frontend-developer', 'url' => 'https://github.com/gilang/belajar-frontend', 'description' => 'Antarmuka kuis adaptif untuk anak SD.'],
                ],
            ],
            [
                'username' => 'rani',
                'name' => 'Rani Putri',
                'email' => 'rani@kolaboo.test',
                'headline' => 'Backend Developer',
                'bio' => 'Senang mengolah data transaksi dan membangun layanan yang andal.',
                'skills' => ['backend-development' => 4, 'sql' => 4, 'laravel' => 3],
                'interests' => ['backend-development', 'business-digital'],
                'experiences' => [
                    ['title' => 'Prediksi Stok Toko', 'role' => 'backend-developer', 'year' => 2025, 'description' => 'Menyiapkan data penjualan dan endpoint prediksi.', 'skills' => ['backend-development', 'sql']],
                ],
                'portfolios' => [
                    ['title' => 'Backend Prediksi Stok', 'role' => 'backend-developer', 'url' => 'https://github.com/rani/stok-backend', 'description' => 'Layanan data penjualan dan prediksi stok.'],
                ],
            ],
            [
                'username' => 'leci',
                'name' => 'Leci Ananda',
                'email' => 'leci@kolaboo.test',
                'headline' => 'Data Analyst',
                'bio' => 'Suka mencari pola menarik dari data pendidikan dan bisnis.',
                'skills' => ['python' => 4, 'sql' => 4, 'pandas' => 4, 'data-visualization' => 3],
                'interests' => ['data-science', 'business-digital', 'education-tech'],
                'experiences' => [
                    ['title' => 'Analisis Data Pendidikan', 'role' => 'data-analyst', 'year' => 2024, 'description' => 'Menganalisis data partisipasi belajar siswa.', 'skills' => ['python', 'sql', 'pandas']],
                ],
                'portfolios' => [
                    ['title' => 'Analisis Partisipasi Belajar', 'role' => 'data-analyst', 'url' => 'https://github.com/leci/analisis-belajar', 'description' => 'Notebook analisis data pendidikan.'],
                ],
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => Hash::make('password'),
                ],
            );

            $profile = Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $data['name'],
                    'headline' => $data['headline'],
                    'bio' => $data['bio'],
                    'location' => 'Surabaya',
                    'visibility' => ProfileVisibility::Public,
                    'github_url' => 'https://github.com/'.$data['username'],
                    'portfolio_url' => 'https://github.com/'.$data['username'],
                ],
            );

            $skillSync = [];

            foreach ($data['skills'] as $slug => $level) {
                $skill = Skill::where('slug', $slug)->firstOrFail();
                $skillSync[$skill->id] = ['level' => $level];
            }

            $profile->skills()->sync($skillSync);
            $profile->interests()->sync(Interest::whereIn('slug', $data['interests'])->pluck('id')->all());

            foreach ($data['experiences'] as $experienceData) {
                $experience = Experience::updateOrCreate(
                    ['profile_id' => $profile->id, 'title' => $experienceData['title']],
                    [
                        'role_id' => Role::where('slug', $experienceData['role'])->value('id'),
                        'role_title' => Role::where('slug', $experienceData['role'])->value('name'),
                        'year' => $experienceData['year'],
                        'description' => $experienceData['description'],
                    ],
                );

                $experience->skills()->sync(Skill::whereIn('slug', $experienceData['skills'])->pluck('id')->all());
            }

            foreach ($data['portfolios'] as $portfolioData) {
                Portfolio::updateOrCreate(
                    ['profile_id' => $profile->id, 'title' => $portfolioData['title']],
                    [
                        'role_id' => Role::where('slug', $portfolioData['role'])->value('id'),
                        'url' => $portfolioData['url'],
                        'description' => $portfolioData['description'],
                    ],
                );
            }
        }
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'slug' => 'marketplace-umkm',
                'owner' => 'shafa',
                'title' => 'Marketplace UMKM',
                'category' => 'bisnis-digital',
                'work_mode' => WorkMode::Hybrid,
                'duration' => '3 bulan',
                'description' => 'Platform digital yang menghubungkan pelaku usaha mikro lokal dengan pembeli, lengkap dengan katalog produk, pesanan, dan pembayaran sederhana.',
                'roles' => [
                    ['ui-ux-designer', 1],
                    ['frontend-developer', 1],
                    ['backend-developer', 1],
                    ['data-analyst', 1],
                ],
                'members' => [
                    ['citra', 'ui-ux-designer', 'UI/UX Designer'],
                    ['budi', 'frontend-developer', 'Frontend Developer'],
                    ['cherry', 'backend-developer', 'Backend Developer'],
                ],
            ],
            [
                'slug' => 'dashboard-banjir-kota',
                'owner' => 'rafi',
                'title' => 'Dashboard Banjir Kota',
                'category' => 'data',
                'work_mode' => WorkMode::Online,
                'duration' => '2 bulan',
                'description' => 'Dasbor visual yang memantau tinggi muka air, curah hujan, dan titik rawan banjir agar warga dan petugas bisa mengambil keputusan lebih cepat.',
                'roles' => [
                    ['frontend-developer', 1],
                    ['data-analyst', 1],
                ],
                'members' => [
                    ['dinda', 'frontend-developer', 'Frontend Developer'],
                ],
            ],
            [
                'slug' => 'aplikasi-belajar-anak',
                'owner' => 'laras',
                'title' => 'Aplikasi Belajar Anak',
                'category' => 'pendidikan',
                'work_mode' => WorkMode::Online,
                'duration' => '3 bulan',
                'description' => 'Aplikasi belajar interaktif untuk anak SD dengan kuis adaptif yang menyesuaikan tingkat kesulitan berdasarkan kemampuan anak.',
                'roles' => [
                    ['frontend-developer', 1],
                    ['data-analyst', 1],
                ],
                'members' => [
                    ['gilang', 'frontend-developer', 'Frontend Developer'],
                ],
            ],
            [
                'slug' => 'prediksi-stok-toko',
                'owner' => 'dimas',
                'title' => 'Prediksi Stok Toko',
                'category' => 'bisnis-digital',
                'work_mode' => WorkMode::Hybrid,
                'duration' => '6 minggu',
                'description' => 'Model prediksi kebutuhan stok untuk toko kelontong berdasarkan riwayat penjualan musiman, supaya pemilik toko tidak kehabisan atau kelebihan stok.',
                'roles' => [
                    ['backend-developer', 1],
                    ['data-analyst', 1],
                ],
                'members' => [
                    ['rani', 'backend-developer', 'Backend Developer'],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $owner = User::where('username', $data['owner'])->firstOrFail();
            $projectRoleCapacity = array_sum(array_column($data['roles'], 1));

            $project = Project::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'owner_id' => $owner->id,
                    'category_id' => ProjectCategory::where('slug', $data['category'])->value('id'),
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'status' => ProjectStatus::Open,
                    'work_mode' => $data['work_mode'],
                    'duration' => $data['duration'],
                    'capacity' => $projectRoleCapacity + 1,
                ],
            );

            $projectRoles = [];

            foreach ($data['roles'] as $index => [$roleSlug, $capacity]) {
                $role = Role::where('slug', $roleSlug)->firstOrFail();
                $projectRole = ProjectRole::updateOrCreate(
                    ['project_id' => $project->id, 'role_id' => $role->id],
                    ['capacity' => $capacity, 'status' => 'open', 'sort_order' => $index],
                );

                $skillSync = [];

                foreach ($role->skills as $skill) {
                    $skillSync[$skill->id] = [
                        'weight' => $skill->pivot->weight,
                        'required_level' => $skill->pivot->required_level,
                    ];
                }

                $projectRole->skills()->sync($skillSync);
                $projectRoles[$roleSlug] = $projectRole;
            }

            foreach ($data['members'] as [$username, $roleSlug, $roleTitle]) {
                $member = User::where('username', $username)->firstOrFail();

                ProjectMember::updateOrCreate(
                    ['project_id' => $project->id, 'user_id' => $member->id],
                    [
                        'project_role_id' => $projectRoles[$roleSlug]->id,
                        'role_title' => $roleTitle,
                        'status' => MemberStatus::Active,
                        'joined_at' => now(),
                    ],
                );
            }

            foreach ($projectRoles as $projectRole) {
                $filled = $projectRole->members()->where('status', MemberStatus::Active->value)->count();
                $projectRole->update([
                    'status' => $filled >= $projectRole->capacity ? 'closed' : 'open',
                ]);
            }
        }
    }

    private function seedFavorites(): void
    {
        $yanto = User::where('username', 'yanto')->firstOrFail();

        foreach (['marketplace-umkm', 'dashboard-banjir-kota'] as $slug) {
            $project = Project::where('slug', $slug)->firstOrFail();
            ProjectFavorite::updateOrCreate(['user_id' => $yanto->id, 'project_id' => $project->id]);
        }
    }
}
