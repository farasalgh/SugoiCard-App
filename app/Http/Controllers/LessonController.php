<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index($level_id)
    {
        $lessons = Lesson::where('level_id', $level_id)->get();
        return view('lessons.list', compact('lessons'));
    }

    public function show($id)
    {
        // Muat seluruh relasi: slides, letters, words
        $lesson = Lesson::with(['slides', 'letters', 'words'])->findOrFail($id);

        // Ambil slide pertama (intro)
        $slide = $lesson->slides->where('slide_number', 1)->first();

        return view('lessons.show', compact('lesson', 'slide'));
    }
}

