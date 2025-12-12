<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    //
    protected $casts = [
        'content' => 'array'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
