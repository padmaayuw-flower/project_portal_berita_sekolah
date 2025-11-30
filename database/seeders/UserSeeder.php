<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Users
        User::updateOrCreate([
            'email' => 'admin@smktibadung.sch.id',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'bio' => 'System Administrator of SMK TI BADUNG News Portal',
        ]);

        User::updateOrCreate([
            'email' => 'editor@smktibadung.sch.id',
        ], [
            'name' => 'Editor Berita',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'bio' => 'Senior News Editor',
        ]);

        // Create Regular Users
        User::updateOrCreate([
            'email' => 'user@smktibadung.sch.id',
        ], [
            'name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
            'bio' => 'Student at SMK TI BADUNG',
        ]);

        // Create additional test users with Faker
        User::factory()->count(5)->create([
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Create Demo User (credentials configurable via env)
        User::updateOrCreate([
            'email' => env('DEMO_USER_EMAIL', 'demo@example.com'),
        ], [
            'name' => 'Demo User',
            'password' => Hash::make(env('DEMO_USER_PASSWORD', 'password')),
            'role' => 'admin',
            'email_verified_at' => now(),
            'bio' => 'Demo account for quick login and testing.',
        ]);

        $this->command->info('Users seeded successfully!');
    }
}
