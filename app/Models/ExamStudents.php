<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Exams;
use App\Models\User;
use App\Models\StudentAnswers;

class ExamStudents extends Model
{
    protected $table = 'exam_student';
    protected $fillable = [
        'exams_id',
        'student_id',
        'started_at',
        'finished_at',
        'score',
        'status'
    ];

    public function exam()
    {
        return $this->belongsTo(Exams::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers()
    {
        return $this->hasMany(StudentAnswers::class);
    }
}
