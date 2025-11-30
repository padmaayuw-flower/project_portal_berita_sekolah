<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kegiatan Sekolah',
                'description' => 'Informasi tentang kegiatan sekolah, upacara, dan perayaan',
                'color' => '#3B82F6',
                'sort_order' => 1,
            ],
            [
                'name' => 'Akademik',
                'description' => 'Prestasi akademik, kompetisi, dan program pendidikan',
                'color' => '#10B981',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kegiatan Siswa',
                'description' => 'Kegiatan organisasi siswa, klub, dan program ekstrakurikuler',
                'color' => '#F59E0B',
                'sort_order' => 3,
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Berita teknologi, inovasi TI, dan update transformasi digital',
                'color' => '#8B5CF6',
                'sort_order' => 4,
            ],
            [
                'name' => 'Pengumuman',
                'description' => 'Pengumuman resmi sekolah dan pemberitahuan penting',
                'color' => '#EF4444',
                'sort_order' => 5,
            ],
            [
                'name' => 'Prestasi',
                'description' => 'Prestasi siswa dan guru di berbagai bidang',
                'color' => '#EC4899',
                'sort_order' => 6,
            ],
            [
                'name' => 'Kerjasama',
                'description' => 'Program kerjasama dengan industri dan institusi pendidikan',
                'color' => '#14B8A6',
                'sort_order' => 7,
            ],
            [
                'name' => 'Alumni',
                'description' => 'Berita tentang alumni dan kegiatan jejaring alumni',
                'color' => '#6366F1',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);
            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'color' => $category['color'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Categories seeded successfully!');
    }
}
