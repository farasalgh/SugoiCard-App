<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    //
    protected $fillable = [
        'uuid',
        'level_id', 
        'lesson_id',
        'user_name',
        'user_email',
        'generated_at',
    ];


    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
