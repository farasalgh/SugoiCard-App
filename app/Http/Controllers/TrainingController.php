<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Slide;
use Illuminate\Http\Request;


class TrainingController extends Controller
{
    public function start($level_id)
    {
        $lessons = Lesson::where('level_id', $level_id)
            ->orderBy('id')
            ->get()
            ->values();

        if ($lessons->isEmpty()) {
            return redirect()->back()->with('error', 'Level belum memiliki lesson.');
        }

        return redirect("/training/$level_id/0");
    }

    public function run($level_id, $index)
    {
        $lessons = Lesson::where('level_id', $level_id)->get()->values();
        $lesson = $lessons[$index] ?? null;

        // if (!$lesson) {
        //     return view('lessons.complete');
        // }

        if (!$lesson) {
            return redirect('/debug-levels');
        }

        $slide_intro = Slide::where('lesson_id', $lesson->id)
            ->where('slide_number', 1)
            ->first();

        $words = $lesson->words;
        $currentWord = $words[0];

        $letters = mb_str_split($currentWord->word_kana);

        $allDecoys = ['ん', 'そ', 'け', 'み', 'ゆ', 'と', 'ら', 'れ', 'は', 'き', 'も', 'さ'];
        $availableDecoys = array_filter($allDecoys, fn($d) => !in_array($d, $letters));
        shuffle($availableDecoys);
        $decoys = array_slice($availableDecoys, 0, 3);

        $choices = array_merge($letters, $decoys);
        shuffle($choices);

        $map = [];
        foreach (\App\Models\Letter::all() as $l) {
            $map[$l->kana] = $l->romaji; // contoh: 'あ' => 'a'
        }


        return view('lessons.flow', [
            'lesson' => $lesson,
            'slide_intro' => $slide_intro,
            'currentWord' => $currentWord,
            'letters' => $letters,
            'choices' => $choices,
            'level_id' => $level_id,
            'index' => $index,
            'romajiMap' => $map
        ]);
    }



    public function next(Request $req)
    {
        $level_id = $req->level_id;
        $nextIndex = $req->index + 1;

        return redirect("/training/$level_id/$nextIndex");
    }

}
