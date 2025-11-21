<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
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
        // User::factory(10)->create();

        $admin1 = User::factory()->create([
            'name' => 'Admin 1 User',
            'email' => 'admin1@mail.com',
            'type' => 'admin',
            'password' => 'password',
        ]);

        $admin1->teams()->attach(
            Team::create([
                'name' => 'Admin 1 Team',
            ])
        );

        $admin2 = User::factory()->create([
            'name' => 'Admin 2 User',
            'email' => 'admin2@mail.com',
            'type' => 'admin',
            'password' => 'password',
        ]);

        $admin2->teams()->attach(
            Team::create([
                'name' => 'Admin 2 Team',
            ])
        );
    }
}
