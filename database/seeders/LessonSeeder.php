<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lesson;
use App\Models\LessonWord;
use App\Models\Letter;
use App\Models\LessonLetter;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // 1. Data kata dari foto
        // ======================
        $words = [
            ['romaji' => 'inu',     'kana' => 'いぬ',   'meaning' => 'anjing'],
            ['romaji' => 'kasa',    'kana' => 'かさ',   'meaning' => 'payung'],
            ['romaji' => 'tegami',  'kana' => 'てがみ', 'meaning' => 'surat'],
            ['romaji' => 'sakura',  'kana' => 'さくら', 'meaning' => 'sakura'],
            ['romaji' => 'sushi',   'kana' => 'すし',   'meaning' => 'sushi'],
            ['romaji' => 'neko',    'kana' => 'ねこ',   'meaning' => 'kucing'],
            ['romaji' => 'kuruma',  'kana' => 'くるま', 'meaning' => 'mobil'],
            ['romaji' => 'tamago',  'kana' => 'たまご', 'meaning' => 'telur'],
            ['romaji' => 'uma',     'kana' => 'うま',   'meaning' => 'kuda'],
            ['romaji' => 'ehon',    'kana' => 'えほん', 'meaning' => 'buku cerita'],
        ];

        // =========================================================
        // 2. Insert 1 lesson untuk level 1
        // =========================================================
        $lesson = Lesson::create([
            'level_id' => 1,
            'title' => 'Latihan Kata Dasar Hiragana',
            'image' => 'cover.png'
        ]);

        // =========================================================
        // 3. Insert WORDS ke lesson_words + kumpulkan huruf romaji
        // =========================================================
        $allLetters = [];

        foreach ($words as $w) {

            LessonWord::create([
                'lesson_id'   => $lesson->id,
                'word_romaji' => $w['romaji'],
                'word_kana'   => $w['kana'],
                'meaning'     => $w['meaning'],
                'image'       => $w['romaji'] . '.png', // ame.png, neko.png, dll
                'audio'       => $w['romaji'] . '.mp3',
            ]);

            // =====================================================
            // 4. Pisahkan huruf-huruf romaji → untuk pivot
            // =====================================================
            $letters = preg_split('//u', $w['romaji'], -1, PREG_SPLIT_NO_EMPTY);
            foreach ($letters as $ltr) {
                $allLetters[] = $ltr;
            }
        }

        $allLetters = array_unique($allLetters); // hilangkan duplikat

        // ============================================================
        // 5. Insert LETTERS (jika belum ada)
        //    contoh: i, n, u, k, a, s, g, m, r, h, o, t
        // ============================================================
        $romajiToKana = [
            'a' => 'あ', 'i' => 'い', 'u' => 'う', 'e' => 'え', 'o' => 'お',
            'k' => 'か', 's' => 'さ', 't' => 'た', 'n' => 'な', 'h' => 'は',
            'm' => 'ま', 'r' => 'ら', 'g' => 'が'
        ];

        foreach ($allLetters as $ltr) {

            $letter = Letter::firstOrCreate(
                ['romaji' => $ltr],
                [
                    'kana'       => $romajiToKana[$ltr] ?? $ltr,
                    'audio_path' => $ltr . '.mp3',
                    'image_path' => $ltr . '.png'
                ]
            );

            // buat pivot lesson_letters
            LessonLetter::create([
                'lesson_id' => $lesson->id,
                'letter_id' => $letter->id,
                'order'     => 1
            ]);
        }

        echo "Seeder Lesson + Words + Letters sukses.\n";
    }
}
