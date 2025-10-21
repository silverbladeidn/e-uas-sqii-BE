<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Questions;


class QuestionOptions extends Model
{
    protected $fillable = [
        'question_id',
        'option_text',
        'option_image',
        'is_correct',
        'match_key'
    ];

    public function question()
    {
        return $this->belongsTo(Questions::class, 'question_id');
    }
}
