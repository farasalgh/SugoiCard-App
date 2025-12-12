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
                $letterImagePath = $letterData['image']->storeAs('letters', $letterImageName, 'public');

                // === Upload audio huruf ===
                $letterAudioName = $letterData['romaji'] . "." . $letterData['audio']->getClientOriginalExtension();
                $letterAudioPath = $letterData['audio']->storeAs('letters', $letterAudioName, 'public');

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
                    $wordImgPath = $wordData['image']->storeAs('words', $wordImgName, 'public');

                    // Upload audio kata
                    $wordAudioName = $wordData['romaji'] . "." . $wordData['audio']->getClientOriginalExtension();
                    $wordAudioPath = $wordData['audio']->storeAs('words', $wordAudioName, 'public');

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

        // Update basic info level
        $level->update([
            'name' => $request->name,
            'order' => $request->order
        ]);

        // ==========================
        // LOOP SEMUA HURUF
        // ==========================
        foreach ($request->letters as $letterId => $letterData) {

            // ==========================
            // UPDATE LETTER LAMA
            // ==========================
            if (is_numeric($letterId)) {

                $letter = Letter::find($letterId);

                // ganti gambar jika ada
                if ($request->hasFile("letters.$letterId.image")) {
                    $img = $request->file("letters.$letterId.image");
                    $imgPath = $img->storeAs("letters", $letter->romaji . "." . $img->getClientOriginalExtension(), "public");
                    $letter->image_path = "storage/" . $imgPath;
                }

                // ganti audio jika ada
                if ($request->hasFile("letters.$letterId.audio")) {
                    $aud = $request->file("letters.$letterId.audio");
                    $audPath = $aud->storeAs("letters", $letter->romaji . "." . $aud->getClientOriginalExtension(), "public");
                    $letter->audio_path = "storage/" . $audPath;
                }

                // update text field
                $letter->kana = $letterData['kana'];
                $letter->save();

                // update lesson title
                $lesson = $letter->lesson;
                if ($lesson) {
                    $lesson->title = strtoupper($letterData['romaji']);
                    $lesson->save();
                }
            }

            // ==========================
            // TAMBAH HURUF BARU
            // ==========================
            else {

                $new = $letterData;

                // Ambil file aman
                $img = $request->file("letters.$letterId.image") ?? null;
                $aud = $request->file("letters.$letterId.audio") ?? null;

                $imgPath = null;
                $audPath = null;

                if ($img) {
                    $imgPath = $img->storeAs("letters", $new['romaji'] . "." . $img->getClientOriginalExtension(), "public");
                }

                if ($aud) {
                    $audPath = $aud->storeAs("letters", $new['romaji'] . "." . $aud->getClientOriginalExtension(), "public");
                }

                // Buat letter
                $letter = Letter::create([
                    "romaji" => $new['romaji'],
                    "kana" => $new['kana'],
                    "image_path" => $imgPath ? "storage/" . $imgPath : null,
                    "audio_path" => $audPath ? "storage/" . $audPath : null,
                ]);

                // Buat lesson
                Lesson::create([
                    "level_id" => $level->id,
                    "title" => strtoupper($new['romaji']),
                    "image" => $imgPath ? "storage/" . $imgPath : null,
                ]);
            }

            // ==========================
            // UPDATE & TAMBAH KATA
            // ==========================
            if (isset($letterData['words'])) {
                foreach ($letterData['words'] as $wordId => $wordData) {

                    // ***********************
                    // UPDATE KATA LAMA
                    // ***********************
                    if (is_numeric($wordId)) {

                        $word = LessonWord::find($wordId);

                        if (isset($wordData['romaji']))
                            $word->word_romaji = $wordData['romaji'];

                        $word->word_kana = $wordData['kana'] ?? $word->word_kana;
                        $word->meaning = $wordData['meaning'] ?? $word->meaning;

                        // ganti gambar jika ada
                        if ($request->hasFile("letters.$letterId.words.$wordId.image")) {
                            $img = $request->file("letters.$letterId.words.$wordId.image");
                            $path = $img->storeAs("words", $word->word_romaji . "." . $img->getClientOriginalExtension(), "public");
                            $word->image = "storage/" . $path;
                        }

                        // ganti audio jika ada
                        if ($request->hasFile("letters.$letterId.words.$wordId.audio")) {
                            $aud = $request->file("letters.$letterId.words.$wordId.audio");
                            $path = $aud->storeAs("words", $word->word_romaji . "." . $aud->getClientOriginalExtension(), "public");
                            $word->audio = "storage/" . $path;
                        }

                        $word->save();
                    }

                    // ***********************
                    // TAMBAH KATA BARU
                    // ***********************
                    else {

                        $img = $request->file("letters.$letterId.words.$wordId.image") ?? null;
                        $aud = $request->file("letters.$letterId.words.$wordId.audio") ?? null;

                        $imgPath = null;
                        $audPath = null;

                        if ($img) {
                            $imgPath = $img->storeAs("words", $wordData['romaji'] . "." . $img->getClientOriginalExtension(), "public");
                        }

                        if ($aud) {
                            $audPath = $aud->storeAs("words", $wordData['romaji'] . "." . $aud->getClientOriginalExtension(), "public");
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
