<?php

namespace Database\Seeders;

use App\Models\LessonWord;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonWordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $words = [
            // Lesson 1 - Ame
            ['lesson_id' => 1, 'word_romaji' => 'ame', 'word_kana' => 'あめ', 'meaning' => 'Hujan', 'image' => 'ame.png', 'audio' => 'ame.mp3'],

            // Lesson 2 - Aki
            ['lesson_id' => 2, 'word_romaji' => 'aki', 'word_kana' => 'あき', 'meaning' => 'Musim Gugur', 'image' => 'aki.png', 'audio' => 'aki.mp3'],

            // Lesson 3 - Tori
            ['lesson_id' => 3, 'word_romaji' => 'tori', 'word_kana' => 'とり', 'meaning' => 'Burung', 'image' => 'tori.png', 'audio' => 'tori.mp3'],

            // Lesson 4 - Kasa
            ['lesson_id' => 4, 'word_romaji' => 'kasa', 'word_kana' => 'かさ', 'meaning' => 'Payung', 'image' => 'kasa.png', 'audio' => 'kasa.mp3'],
        ];

        foreach ($words as $w) {
            LessonWord::create($w);
        }
    }
}
