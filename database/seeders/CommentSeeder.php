<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $news = News::all();
        $users = User::where('role', 'user')->get();

        // Create random comments
        foreach ($news as $article) {
            // Random number of comments per article (0-8)
            $commentCount = rand(0, 8);
            
            for ($i = 0; $i < $commentCount; $i++) {
                Comment::create([
                    'news_id' => $article->id,
                    'user_id' => $users->random()->id,
                    'content' => $faker->paragraph(rand(2, 4)),
                    'approved' => rand(0, 1) === 1, // 50% chance of being approved
                ]);
            }
        }

        $this->command->info('Comments seeded successfully!');
    }
}
