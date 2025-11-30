<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\News;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call application seeders in correct order
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
        ]);

        if (News::count() === 0) {
            $this->call([
                NewsSeeder::class,
                CommentSeeder::class,
            ]);
        }
    }
}
