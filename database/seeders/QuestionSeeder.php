<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Questions;
use App\Models\QuestionOptions;
use App\Models\Exams;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // === Multiple Choice untuk Exam Biologi (ID 1) ===
        $q1 = Questions::create([
            'teacher_id' => 2, // Guru Biologi
            'subject_id' => 1, // Biologi
            'type' => 'multiple_choice',
            'question_text' => 'Organel sel yang berfungsi sebagai tempat fotosintesis adalah?',
        ]);

        QuestionOptions::insert([
            ['question_id' => $q1->id, 'option_text' => 'Kloroplas', 'is_correct' => true],
            ['question_id' => $q1->id, 'option_text' => 'Mitokondria', 'is_correct' => false],
            ['question_id' => $q1->id, 'option_text' => 'Ribosom', 'is_correct' => false],
            ['question_id' => $q1->id, 'option_text' => 'Nukleus', 'is_correct' => false],
        ]);

        DB::table('exam_question')->insert([
            'exams_id' => 1, // Exam Biologi
            'question_id' => $q1->id,
            'order' => 1,
        ]);

        // === True False untuk Exam Biologi (ID 1) ===
        $q2 = Questions::create([
            'teacher_id' => 2, // Guru Biologi
            'subject_id' => 1, // Biologi
            'type' => 'true_false',
            'question_text' => 'Mamalia adalah hewan berdarah dingin?',
        ]);

        QuestionOptions::insert([
            ['question_id' => $q2->id, 'option_text' => 'True', 'is_correct' => false],
            ['question_id' => $q2->id, 'option_text' => 'False', 'is_correct' => true],
        ]);

        DB::table('exam_question')->insert([
            'exams_id' => 1, // Exam Biologi
            'question_id' => $q2->id,
            'order' => 2,
        ]);

        // === Essay untuk Exam Matematika (ID 2) ===
        $q3 = Questions::create([
            'teacher_id' => 3, // Guru Matematika
            'subject_id' => 2, // Matematika
            'type' => 'essay',
            'question_text' => 'Sebuah koloni bakteri memiliki 1000 bakteri. Setiap jam, jumlah bakteri menjadi dua kali lipat karena proses pembelahan diri. Berapa jumlah bakteri setelah 5 jam?',
        ]);

        DB::table('exam_question')->insert([
            'exams_id' => 2, // Exam Matematika
            'question_id' => $q3->id,
            'order' => 1,
        ]);

        // === Multiple Choice untuk Exam Matematika (ID 2) ===
        $q4 = Questions::create([
            'teacher_id' => 3, // Guru Matematika
            'subject_id' => 2, // Matematika
            'type' => 'multiple_choice',
            'question_text' => 'Jika x + 5 = 12, maka nilai x adalah?',
        ]);

        QuestionOptions::insert([
            ['question_id' => $q4->id, 'option_text' => '7', 'is_correct' => true],
            ['question_id' => $q4->id, 'option_text' => '6', 'is_correct' => false],
            ['question_id' => $q4->id, 'option_text' => '8', 'is_correct' => false],
            ['question_id' => $q4->id, 'option_text' => '17', 'is_correct' => false],
        ]);

        DB::table('exam_question')->insert([
            'exams_id' => 2, // Exam Matematika
            'question_id' => $q4->id,
            'order' => 2,
        ]);

        // === Matching untuk Exam Matematika (ID 2) ===
        $q5 = Questions::create([
            'teacher_id' => 3, // Guru Matematika
            'subject_id' => 2, // Matematika
            'type' => 'matching',
            'question_text' => 'Cocokkan bentuk geometri dengan jumlah sisinya!',
        ]);

        QuestionOptions::insert([
            ['question_id' => $q5->id, 'option_text' => 'Segitiga', 'match_key' => 'A'],
            ['question_id' => $q5->id, 'option_text' => '3 sisi', 'match_key' => 'A'],
            ['question_id' => $q5->id, 'option_text' => 'Persegi', 'match_key' => 'B'],
            ['question_id' => $q5->id, 'option_text' => '4 sisi', 'match_key' => 'B'],
            ['question_id' => $q5->id, 'option_text' => 'Segilima', 'match_key' => 'C'],
            ['question_id' => $q5->id, 'option_text' => '5 sisi', 'match_key' => 'C'],
        ]);

        DB::table('exam_question')->insert([
            'exams_id' => 2, // Exam Matematika
            'question_id' => $q5->id,
            'order' => 3,
        ]);

        echo "Question seeder berhasil!\n";
        echo "- Exam 1 (Biologi): 2 soal\n";
        echo "- Exam 2 (Matematika): 3 soal\n";
    }
}
