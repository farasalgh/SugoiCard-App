<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'level_id',
        'title',
        'image',
        'word',
        'audio_word'
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function slides()
    {
        return $this->hasMany(Slide::class);
    }

    public function letters()
    {
        return $this->belongsToMany(Letter::class, 'lesson_letters')->withPivot('order');
    }
    
    public function words()
    {
        return $this->hasMany(LessonWord::class);
    }
}

