<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exams;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        Exams::insert([
            [
                'subject_id' => 1,
                'teacher_id' => 2,
                'title' => 'Ujian Biologi Akhir Semester',
                'description' => 'Tes UAS Biologi kelas XII',
                'start_time' => now()->addDays(1),
                'end_time' => now()->addDays(1)->addHours(2),
                'duration' => 120
            ],
            [
                'subject_id' => 2,
                'teacher_id' => 3,
                'title' => 'Ujian MTK Akhir Semester',
                'description' => 'Tes UAS MTK kelas XII',
                'start_time' => now()->addDays(2),
                'end_time' => now()->addDays(2)->addHours(2),
                'duration' => 120
            ]
        ]);
    }
}
