<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::Create([
            'name' => 'I Nyoman Intan Mulya Arsane',
            'nip' => '2024030001',
            'password' => bcrypt('123456'),
            'role' => 'admin',
        ]);

        \App\Models\User::Create([
            'name' => 'Nizar',
            'nip' => '2025010025',
            'password' => bcrypt('123456'),
            'role' => 'admin',
        ]);
    }
}
