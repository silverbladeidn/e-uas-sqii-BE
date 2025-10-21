<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Questions;
use App\Models\Exams;
use App\Models\User;

class Subjects extends Model
{
    protected $fillable = ['name', 'description', 'teacher_id'];

    public function questions()
    {
        return $this->hasMany(Questions::class, 'subject_id');
    }

    public function exams()
    {
        return $this->hasMany(Exams::class, 'subject_id');
    }

    /**
     * Teacher yang mengampu subject ini (one-to-many)
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
