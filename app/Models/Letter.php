<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    //
    protected $fillable = [
        'romaji',
        'kana',
        'image_path',
        'audio_path',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

}
