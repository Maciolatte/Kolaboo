<?php

namespace Database\Seeders;

use App\Models\Interest;
use App\Models\ProjectCategory;
use App\Models\Role;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'python' => ['Python', 'Data'],
            'sql' => ['SQL', 'Data'],
            'pandas' => ['Pandas', 'Data'],
            'machine-learning' => ['Machine Learning', 'Data'],
            'data-visualization' => ['Data Visualization', 'Data'],
            'figma' => ['Figma', 'Desain'],
            'ui-ux-design' => ['UI/UX Design', 'Desain'],
            'frontend-development' => ['Frontend Development', 'Engineering'],
            'javascript' => ['JavaScript', 'Engineering'],
            'backend-development' => ['Backend Development', 'Engineering'],
            'laravel' => ['Laravel', 'Engineering'],
            'rest-api' => ['REST API', 'Engineering'],
            'project-management' => ['Project Management', 'Manajemen'],
            'communication' => ['Communication', 'Soft Skill'],
            'problem-solving' => ['Problem Solving', 'Soft Skill'],
            'git' => ['Git', 'Engineering'],
        ];

        foreach ($skills as $slug => [$name, $category]) {
            Skill::updateOrCreate(['slug' => $slug], ['name' => $name, 'category' => $category]);
        }

        $interests = [
            'data-science' => 'Data Science',
            'ui-ux' => 'UI/UX',
            'backend-development' => 'Backend Development',
            'frontend-development' => 'Frontend Development',
            'mobile-development' => 'Mobile Development',
            'business-digital' => 'Business Digital',
            'education-tech' => 'Education Tech',
            'health-tech' => 'Health Tech',
            'project-management' => 'Project Management',
            'open-source' => 'Open Source',
        ];

        foreach ($interests as $slug => $name) {
            Interest::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $categories = [
            'bisnis-digital' => ['Bisnis Digital', 'Produk digital untuk UMKM dan bisnis lokal.'],
            'data' => ['Data', 'Analitik, dashboard, dan model data.'],
            'pendidikan' => ['Pendidikan', 'Teknologi pembelajaran dan edukasi.'],
            'kesehatan' => ['Kesehatan', 'Solusi digital untuk layanan kesehatan.'],
            'sosial' => ['Sosial', 'Proyek berdampak bagi masyarakat.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            ProjectCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $description]);
        }

        $roles = [
            'project-manager' => [
                'name' => 'Project Manager',
                'description' => 'Mengatur perencanaan, prioritas, dan koordinasi tim.',
                'icon' => 'flag',
                'skills' => [
                    'project-management' => [5, 3],
                    'communication' => [4, 3],
                    'problem-solving' => [3, 3],
                ],
                'interests' => ['project-management', 'open-source', 'business-digital'],
            ],
            'ui-ux-designer' => [
                'name' => 'UI/UX Designer',
                'description' => 'Merancang pengalaman dan antarmuka pengguna.',
                'icon' => 'palette',
                'skills' => [
                    'figma' => [5, 3],
                    'ui-ux-design' => [5, 3],
                    'communication' => [2, 2],
                    'frontend-development' => [1, 2],
                ],
                'interests' => ['ui-ux', 'frontend-development', 'education-tech'],
            ],
            'frontend-developer' => [
                'name' => 'Frontend Developer',
                'description' => 'Membangun antarmuka web yang responsif dan aksesibel.',
                'icon' => 'code',
                'skills' => [
                    'frontend-development' => [5, 3],
                    'javascript' => [4, 3],
                    'git' => [2, 2],
                    'figma' => [1, 2],
                ],
                'interests' => ['frontend-development', 'open-source', 'mobile-development'],
            ],
            'backend-developer' => [
                'name' => 'Backend Developer',
                'description' => 'Membangun API, logika bisnis, dan integrasi database.',
                'icon' => 'server',
                'skills' => [
                    'backend-development' => [5, 3],
                    'laravel' => [4, 3],
                    'sql' => [3, 3],
                    'rest-api' => [4, 3],
                    'git' => [2, 2],
                ],
                'interests' => ['backend-development', 'open-source', 'business-digital'],
            ],
            'data-analyst' => [
                'name' => 'Data Analyst',
                'description' => 'Mengolah data, menyusun metrik, dan menyajikan insight.',
                'icon' => 'chart',
                'skills' => [
                    'python' => [5, 3],
                    'sql' => [5, 3],
                    'pandas' => [4, 3],
                    'data-visualization' => [4, 3],
                    'machine-learning' => [3, 2],
                    'problem-solving' => [2, 2],
                ],
                'interests' => ['data-science', 'business-digital', 'health-tech'],
            ],
        ];

        foreach ($roles as $slug => $data) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                ['name' => $data['name'], 'description' => $data['description'], 'icon' => $data['icon']],
            );

            $skillSync = [];

            foreach ($data['skills'] as $skillSlug => [$weight, $requiredLevel]) {
                $skill = Skill::where('slug', $skillSlug)->firstOrFail();
                $skillSync[$skill->id] = ['weight' => $weight, 'required_level' => $requiredLevel];
            }

            $role->skills()->sync($skillSync);

            $interestIds = Interest::whereIn('slug', $data['interests'])->pluck('id')->all();
            $role->interests()->sync($interestIds);
        }
    }
}
