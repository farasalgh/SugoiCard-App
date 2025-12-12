<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonWord extends Model
{
    //
    protected $fillable = [
        'lesson_id',
        'letter_id',
        'word_romaji',
        'word_kana',
        'meaning',
        'image',
        'audio',
    ];
}
