<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@cbt.test',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ],
            [
                'name' => 'Guru Biologi',
                'email' => 'guru.bio@cbt.test',
                'password' => Hash::make('password'),
                'role' => 'teacher'
            ],
            [
                'name' => 'Guru Matematika',
                'email' => 'guru.mtk@cbt.test',
                'password' => Hash::make('password'),
                'role' => 'teacher'
            ],
            [
                'name' => 'Siswa 1',
                'email' => 'siswa1@cbt.test',
                'password' => Hash::make('password'),
                'role' => 'student'
            ],
            [
                'name' => 'Siswa 2',
                'email' => 'siswa2@cbt.test',
                'password' => Hash::make('password'),
                'role' => 'student'
            ],
        ]);
    }
}
