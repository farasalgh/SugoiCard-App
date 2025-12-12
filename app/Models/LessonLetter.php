<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonLetter extends Model
{
    //
    protected $fillable = [
        'lesson_id',
        'letter_id',
        'order',
    ];
}
