<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exams extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'subject_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'duration',
        'is_published'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_published' => 'boolean'
    ];

    /**
     * Relationship dengan teacher
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Relationship dengan subject
     */
    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subject_id');
    }

    /**
     * Relationship dengan questions - menggunakan exams_id
     */
    public function questions()
    {
        return $this->belongsToMany(Questions::class, 'exam_question', 'exams_id', 'question_id')
            ->withPivot('order')
            ->orderBy('exam_question.order')
            ->withTimestamps();
    }

    /**
     * Cek apakah exam sedang berlangsung
     */
    public function isOngoing()
    {
        $now = now();
        return $now >= $this->start_time && $now <= $this->end_time;
    }

    /**
     * Cek apakah exam sudah selesai
     */
    public function isFinished()
    {
        return now() > $this->end_time;
    }

    /**
     * Cek apakah exam belum mulai
     */
    public function isUpcoming()
    {
        return now() < $this->start_time;
    }
}
