<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Lesson;
use App\Models\Letter;
use App\Models\LessonWord;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLevelController extends Controller
{
    public function index()
    {
        $levels = Level::all();
        return view('admin.level.index', compact('levels'));
    }

    public function create()
    {
        return view('admin.level.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'order' => 'required|integer',
            'letters' => 'required|array',

            'letters.*.image' => 'required|image',
            'letters.*.audio' => 'required|file', // bebas format audio

            'letters.*.words' => 'required|array',
            'letters.*.words.*.image' => 'required|image',
            'letters.*.words.*.audio' => 'required|file', // bebas format audio
        ]);


        DB::beginTransaction();

        try {

            // 1. Create Level
            $level = Level::create([
                'name' => $request->name,
                'order' => $request->order
            ]);

            foreach ($request->letters as $letterIndex => $letterData) {

                // === Upload gambar huruf ===
                $letterImageName = $letterData['romaji'] . "." . $letterData['image']->getClientOriginalExtension();
                $letterImagePath = $letterData['image']->storeAs('images/letters', $letterImageName, 'public');

                // === Upload audio huruf ===
                $letterAudioName = $letterData['romaji'] . "." . $letterData['audio']->getClientOriginalExtension();
                $letterAudioPath = $letterData['audio']->storeAs('audio/letters', $letterAudioName, 'public');


                // 2. Create LETTER
                $letter = Letter::create([
                    "romaji" => $letterData['romaji'],
                    "kana" => $letterData['kana'],
                    "audio_path" => "storage/" . $letterAudioPath,
                    "image_path" => "storage/" . $letterImagePath,
                ]);

                // 3. Create LESSON
                $lesson = Lesson::create([
                    "level_id" => $level->id,
                    "title" => strtoupper($letterData['romaji']),
                    "image" => "storage/" . $letterImagePath
                ]);

                DB::table("lesson_letters")->insert([
                    "lesson_id" => $lesson->id,
                    "letter_id" => $letter->id,
                    "order" => 1,
                ]);

                // 4. Loop kata
                foreach ($letterData['words'] as $wordData) {

                    // Upload gambar kata
                    $wordImgName = $wordData['romaji'] . "." . $wordData['image']->getClientOriginalExtension();
                    $wordImgPath = $wordData['image']->storeAs('images/words', $wordImgName, 'public');

                    // Upload audio kata
                    $wordAudioName = $wordData['romaji'] . "." . $wordData['audio']->getClientOriginalExtension();
                    $wordAudioPath = $wordData['audio']->storeAs('audio/words', $wordAudioName, 'public');


                    LessonWord::create([
                        "lesson_id" => $lesson->id,
                        "word_romaji" => $wordData['romaji'],
                        "word_kana" => $wordData['kana'],
                        "meaning" => $wordData['meaning'],
                        "image" => "storage/" . $wordImgPath,
                        "audio" => "storage/" . $wordAudioPath,
                    ]);
                }

                // Slides tetap seperti kode sebelumnya
            }

            DB::commit();
            return back()->with('success', 'Level berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }

    }

    public function edit($id)
    {
        $level = Level::with(['lessons.words', 'lessons.letters'])->findOrFail($id);

        return view('admin.level.edit', compact('level'));
    }


    public function update(Request $request, $id)
    {
        $level = Level::findOrFail($id);

        DB::beginTransaction();

        try {

            // ==================================
            // UPDATE LEVEL
            // ==================================
            $level->update([
                'name' => $request->name,
                'order' => $request->order
            ]);

            // ==================================
            // LOOP SEMUA HURUF (LETTER)
            // ==================================
            foreach ($request->letters as $letterId => $letterData) {

                // ======================================================
                // 1. UPDATE EXISTING LETTER
                // ======================================================
                if (is_numeric($letterId)) {

                    $letter = Letter::findOrFail($letterId);

                    // ========== UPDATE IMAGE ==========
                    if ($request->hasFile("letters.$letterId.image")) {
                        $img = $request->file("letters.$letterId.image");
                        $path = $img->storeAs(
                            "images/letters",
                            $letter->romaji . "." . $img->getClientOriginalExtension(),
                            "public"
                        );
                        $letter->image_path = "storage/" . $path;
                    }

                    // ========== UPDATE AUDIO ==========
                    if ($request->hasFile("letters.$letterId.audio")) {
                        $aud = $request->file("letters.$letterId.audio");
                        $path = $aud->storeAs(
                            "audio/letters",
                            $letter->romaji . "." . $aud->getClientOriginalExtension(),
                            "public"
                        );
                        $letter->audio_path = "storage/" . $path;
                    }

                    // UPDATE TEXT FIELD
                    $letter->kana = $letterData['kana'];
                    $letter->save();

                    // UPDATE LESSON (title + image)
                    $lesson = $letter->lesson;
                    if ($lesson) {
                        $lesson->title = strtoupper($letterData['romaji']);

                        // kalau gambar huruf diupdate, gunakan untuk cover lesson
                        if ($letter->image_path) {
                            $lesson->image = $letter->image_path;
                        }

                        $lesson->save();
                    }
                }

                // ======================================================
                // 2. CREATE NEW LETTER
                // ======================================================
                else {

                    $img = $request->file("letters.$letterId.image") ?? null;
                    $aud = $request->file("letters.$letterId.audio") ?? null;

                    $imgPath = null;
                    $audPath = null;

                    if ($img) {
                        $imgPath = $img->storeAs(
                            "images/letters",
                            $letterData['romaji'] . "." . $img->getClientOriginalExtension(),
                            "public"
                        );
                    }

                    if ($aud) {
                        $audPath = $aud->storeAs(
                            "audio/letters",
                            $letterData['romaji'] . "." . $aud->getClientOriginalExtension(),
                            "public"
                        );
                    }

                    $letter = Letter::create([
                        "romaji" => $letterData['romaji'],
                        "kana" => $letterData['kana'],
                        "image_path" => $imgPath ? "storage/" . $imgPath : null,
                        "audio_path" => $audPath ? "storage/" . $audPath : null,
                    ]);

                    // BUAT LESSON UNTUK LETTER BARU
                    $lesson = Lesson::create([
                        "level_id" => $level->id,
                        "title" => strtoupper($letterData['romaji']),
                        "image" => $imgPath ? "storage/" . $imgPath : null,
                    ]);
                }

                // ======================================================
                // 3. UPDATE / ADD WORDS
                // ======================================================
                if (isset($letterData['words'])) {
                    foreach ($letterData['words'] as $wordId => $wordData) {

                        // ------------------------------------------
                        // UPDATE WORD EXISTING
                        // ------------------------------------------
                        if (is_numeric($wordId)) {

                            $word = LessonWord::findOrFail($wordId);

                            $word->word_romaji = $wordData['romaji'];
                            $word->word_kana = $wordData['kana'];
                            $word->meaning = $wordData['meaning'];

                            // UPDATE GAMBAR
                            if ($request->hasFile("letters.$letterId.words.$wordId.image")) {
                                $img = $request->file("letters.$letterId.words.$wordId.image");
                                $path = $img->storeAs(
                                    "images/words",
                                    $word->word_romaji . "." . $img->getClientOriginalExtension(),
                                    "public"
                                );
                                $word->image = "storage/" . $path;
                            }

                            // UPDATE AUDIO
                            if ($request->hasFile("letters.$letterId.words.$wordId.audio")) {
                                $aud = $request->file("letters.$letterId.words.$wordId.audio");
                                $path = $aud->storeAs(
                                    "audio/words",
                                    $word->word_romaji . "." . $aud->getClientOriginalExtension(),
                                    "public"
                                );
                                $word->audio = "storage/" . $path;
                            }

                            $word->save();
                        }

                        // ------------------------------------------
                        // CREATE NEW WORD
                        // ------------------------------------------
                        else {

                            $img = $request->file("letters.$letterId.words.$wordId.image") ?? null;
                            $aud = $request->file("letters.$letterId.words.$wordId.audio") ?? null;

                            $imgPath = null;
                            $audPath = null;

                            if ($img) {
                                $imgPath = $img->storeAs(
                                    "images/words",
                                    $wordData['romaji'] . "." . $img->getClientOriginalExtension(),
                                    "public"
                                );
                            }

                            if ($aud) {
                                $audPath = $aud->storeAs(
                                    "audio/words",
                                    $wordData['romaji'] . "." . $aud->getClientOriginalExtension(),
                                    "public"
                                );
                            }

                            LessonWord::create([
                                "lesson_id" => $letter->lesson->id,
                                "word_romaji" => $wordData['romaji'],
                                "word_kana" => $wordData['kana'],
                                "meaning" => $wordData['meaning'],
                                "image" => $imgPath ? "storage/" . $imgPath : null,
                                "audio" => $audPath ? "storage/" . $audPath : null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Level berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
