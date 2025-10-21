<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamStudents;

class ExamStudentSeeder extends Seeder
{
    public function run(): void
    {
        ExamStudents::insert([
            ['exams_id' => 1, 'student_id' => 4],
            ['exams_id' => 1, 'student_id' => 5],
            ['exams_id' => 2, 'student_id' => 4],
            ['exams_id' => 2, 'student_id' => 5],
        ]);
    }
}
