<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\ApplicationStatus;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Role::create([
            'name' => 'admin',
        ]);
        Role::create([
            'name' => 'user',
        ]);

        ApplicationStatus::create([
            'name' => 'new',
        ]);
        ApplicationStatus::create([
            'name' => 'approved',
        ]);
        ApplicationStatus::create([
            'name' => 'rejected',
        ]);

        User::factory()->create([
            'name' => 'Admins Tamila',
            'email' => 'admins@gmail.com',
            'password' => Hash::make('parole1'),
            'role_id' => 1,
        ]);






    }
}
