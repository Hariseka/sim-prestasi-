<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class KaprodiSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'kaprodi@kampus.ac.id',
            ],
            [
                'name' => 'Kaprodi',
                'role' => 'Kaprodi',
                'password' => 'password123',
            ]
        );
    }
}