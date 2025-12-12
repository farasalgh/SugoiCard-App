<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Letter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonLetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $map = [
            1 => 'ame',
            2 => 'aki',
            3 => 'tori',
            4 => 'kasa',
        ];

        foreach ($map as $lessonId => $word) {

            $letters = $this->splitRomaji($word);
            $order = 1;

            foreach ($letters as $romaji) {

                $letter = Letter::where('romaji', $romaji)->first();

                if (!$letter) {
                    echo "⚠ Huruf tidak ditemukan: $romaji\n";
                    continue;
                }

                Lesson::find($lessonId)
                    ->letters()
                    ->attach($letter->id, ['order' => $order++]);
            }
        }
    }

    // memecah "ame" → [a, m, e], "kasa" → [ka, sa]
    private function splitRomaji($word)
    {
        $result = [];

        $i = 0;
        while ($i < strlen($word)) {

            // cek huruf 2 karakter (ka, sa, ta)
            $two = substr($word, $i, 2);
            if (Letter::where('romaji', $two)->exists()) {
                $result[] = $two;
                $i += 2;
                continue;
            }

            // fallback 1 huruf
            $result[] = substr($word, $i, 1);
            $i++;
        }

        return $result;
    }
}
