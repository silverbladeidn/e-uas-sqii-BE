<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Subjects;
use App\Models\QuestionOptions;
use App\Models\Exams;


class Questions extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'type',
        'question_text',
        'image'
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subject_id'); // Tentukan foreign key
    }

    // Di Questions Model
    public function exams()
    {
        return $this->belongsToMany(Exams::class, 'exam_question', 'question_id', 'exams_id')
            ->withPivot('order')
            ->withTimestamps();
    }

    public function options()
    {
        return $this->hasMany(QuestionOptions::class, 'question_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exams::class, 'exam_id');
    }
}
