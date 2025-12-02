<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Mondhygienist
        User::create([
            'name' => 'Mondhygienist',
            'email' => 'mondhygienist@smilepro.nl',
            'password' => bcrypt('password'),
            'rolename' => 'Mondhygienist',
        ]);

        // Assistent
        User::create([
            'name' => 'Assistent',
            'email' => 'assistent@smilepro.nl',
            'password' => bcrypt('password'),
            'rolename' => 'Assistent',
        ]);

        // Praktijkmanagement
        User::create([
            'name' => 'Praktijkmanagement',
            'email' => 'praktijkmanagement@smilepro.nl',
            'password' => bcrypt('password'),
            'rolename' => 'Praktijkmanagement',
        ]);

        // Patiënt
        User::create([
            'name' => 'Patiënt',
            'email' => 'patient@smilepro.nl',
            'password' => bcrypt('password'),
            'rolename' => 'Patiënt',
        ]);
    }
}
