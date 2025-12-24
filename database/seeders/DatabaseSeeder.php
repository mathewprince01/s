<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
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

       User::factory()->create([
            'name' => 'mathew',
            'email' => 'mathew@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Admin'
        ]);
         User::factory()->create([
            'name' => 'suvisesh',
            'email' => 'suvisesh@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Doctor'
        ]);
         User::factory()->create([
            'name' => 'james',
            'email' => 'james@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Doctor'
        ]);
         User::factory()->create([
            'name' => 'lumen',
            'email' => 'lumen@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Patient'
        ]);
         User::factory()->create([
            'name' => 'yogi',
            'email' => 'yogi@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Patient'
        ]);
    }
}
