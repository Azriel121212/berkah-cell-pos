<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@berkahhub.com'],
            [
                'name' => 'Admin Berkah',
                'password' => \Illuminate\Support\Facades\Hash::make('admin1234'),
                'role' => 'admin',
            ]
        );
    }
}
