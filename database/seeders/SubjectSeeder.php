<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subjects;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        Subjects::insert([
            ['name' => 'Biologi', 'description' => 'Mata pelajaran Biologi', 'teacher_id' => 2],
            ['name' => 'Matematika', 'description' => 'Mata pelajaran Matematika', 'teacher_id' => 3],
        ]);
    }
}
