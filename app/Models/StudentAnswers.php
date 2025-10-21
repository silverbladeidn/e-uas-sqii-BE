<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ExamStudents;
use App\Models\Questions;
use App\Models\QuestionOptions;

class StudentAnswers extends Model
{
    protected $fillable = [
        'exam_student_id',
        'question_id',
        'answer_text',
        'option_id',
        'is_correct'
    ];

    public function examStudent()
    {
        return $this->belongsTo(ExamStudents::class);
    }

    public function question()
    {
        return $this->belongsTo(Questions::class);
    }

    public function option()
    {
        return $this->belongsTo(QuestionOptions::class, 'option_id');
    }
}
