<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    //
    public function openCard($uuid)
    {
        $card = Card::where('uuid', $uuid)->firstOrFail();

        // AMBIL SEMUA LEVEL, BUKAN LEVEL YANG ADA DI CARD
        $levels = Level::orderBy('order')->get();

        return view('card.open', [
            'card' => $card,
            'levels' => $levels
        ]);
    }


}
