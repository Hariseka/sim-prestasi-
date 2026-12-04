<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            [
                'email' => 'mahasiswa@kampus.ac.id',
            ],
            [
                'name' => 'Mahasiswa Demo',
                'role' => 'Mahasiswa',
                'password' => 'password123',
            ]
        );

        Student::updateOrCreate(
            [
                'nim' => 'DEMO2026',
            ],
            [
                'user_id' => $user->id,
                'name' => 'Mahasiswa Demo',
                'cohort' => '2026',
                'study_program' => 'Pendidikan Teknologi Informasi',
            ]
        );
    }
}
