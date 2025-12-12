<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;
use App\Models\Lesson;
use App\Models\Letter;
use App\Models\LessonWord;
use App\Models\Slide;
use Illuminate\Support\Facades\DB;

class JapaneseLessonSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LessonWord::truncate();
        Slide::truncate();
        Lesson::truncate();
        Letter::truncate();
        Level::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ============================
        // 1. BUAT LEVEL DASAR
        // ============================
        $level = Level::create([
            "name"  => "Level 1",
            "order" => 1
        ]);

        // ============================
        // 2. DATA HURUF & KATA BENDA
        // ============================
        $lessonsData = [
            // 1. a (ame, anjing, anggur, asa)
            "a" => [
                "kana" => "あ",
                "words" => [
                    ["ame",  "あめ", "permen"],      // ame (あめ) = permen
                    ["anjing", "いぬ", "anjing"],    // inu (いぬ) = anjing
                    ["asa",  "あさ", "pagi"],       // asa (あさ) = pagi
                    ["aki",  "あき", "musim gugur"]  // aki (あき) = musim gugur (kata tambahan)
                ]
            ],
            // 2. b (buku gambar)
            "b" => [
                "kana" => "え",
                "words" => [
                    ["buku gambar", "えほん", "buku gambar"], // ehon (えほん)
                    ["bijin", "びじん", "wanita cantik"],    // tambahan
                    ["basho", "ばしょ", "tempat"],           // tambahan
                    ["botan", "ぼたん", "tombol"]            // tambahan
                ]
            ],
            // 3. f (fune)
            "f" => [
                "kana" => "ふ",
                "words" => [
                    ["fune", "ふね", "perahu"],          // fune (ふね) = perahu
                    ["furui", "ふるい", "lama/tua"],     // tambahan
                    ["fude", "ふで", "kuas"],            // tambahan
                    ["futon", "ふとん", "kasur"]         // tambahan
                ]
            ],
            // 4. k (kuda)
            "k" => [
                "kana" => "う",
                "words" => [
                    ["kuda", "うま", "kuda"],           // uma (うま)
                    ["kuruma", "くるま", "mobil"],      // kuruma (くるま)
                    ["kasa", "かさ", "payung"],         // kasa (かさ)
                    ["kane", "かね", "uang"],           // okane (おかね) yang sering dipakai (lihat okane)
                ]
            ],
            // 5. m (mobil)
            "m" => [
                "kana" => "む",
                "words" => [
                    ["mobil", "くるま", "mobil"],        // kuruma (くるま)
                    ["mori", "もり", "hutan"],          // mori (もり)
                    ["mizu", "みず", "air"],            // mizu (みず)
                    ["minato", "みなと", "pelabuhan"]   // tambahan
                ]
            ],
            // 6. n (neko, nuno)
            "n" => [
                "kana" => "ね",
                "words" => [
                    ["neko", "ねこ", "kucing"],         // neko (ねこ)
                    ["nuno", "ぬの", "kain"],           // nuno (ぬの)
                    ["nori", "のり", "rumput laut"],    // nori (のり)
                    ["natsu", "なつ", "musim panas"]    // natsu (なつ)
                ]
            ],
            // 7. o (okane)
            "o" => [
                "kana" => "お",
                "words" => [
                    ["okane", "おかね", "uang"],        // okane (おかね)
                    ["oke", "おけ", "ember"],           // oke (おけ)
                    ["omo", "おも", "berat"],           // omo (おも) -- bisa sebagai root
                    ["oni", "おに", "iblis"]            // oni (おに)
                ]
            ],
            // 8. p (payung)
            "p" => [
                "kana" => "ぱ",
                "words" => [
                    ["payung", "かさ", "payung"],       // kasa (かさ)
                    ["pan", "ぱん", "roti"],            // pan (ぱん)
                    ["panda", "ぱんだ", "panda"],        // panda (ぱんだ)
                    ["piza", "ぴざ", "pizza"]           // tambahan
                ]
            ],
            // 9. s (sakura, surat, sushi)
            "s" => [
                "kana" => "さ",
                "words" => [
                    ["sakura", "さくら", "bunga sakura"], // sakura (さくら)
                    ["surat", "てがみ", "surat"],            // tegami (てがみ)
                    ["sushi", "すし", "sushi"],              // sushi (すし)
                    ["sora", "そら", "langit"]               // sora (そら)
                ]
            ],
            // 10. t (tamago, tokei)
            "t" => [
                "kana" => "た",
                "words" => [
                    ["tamago", "たまご", "telur"],      // tamago (たまご)
                    ["tokei", "とけい", "jam"],         // tokei (とけい)
                    ["takoyaki", "たこやき", "jajanan bola gurita"], // takoyaki (たこやき)
                    ["tanuki", "たぬき", "musang rakun"]           // tanuki (たぬき)
                ]
            ],
        ];

        // ============================
        // 3. BUAT LETTER MASTER
        // ============================
        foreach ($lessonsData as $romaji => $data) {
            Letter::create([
                "romaji"     => $romaji,
                "kana"       => $data["kana"],
                "audio_path" => "{$romaji}.mp3",
                "image_path" => "{$romaji}.png",
            ]);
        }

        // ============================
        // 4. BUAT LESSON PER HURUF
        // ============================
        foreach ($lessonsData as $romaji => $data) {
            $letter = Letter::where("romaji", $romaji)->first();

            // BUAT LESSON
            $lesson = Lesson::create([
                "level_id" => $level->id,
                "title"    => strtoupper($romaji),
                "image"    => str_replace(" ", "_", strtolower($data['words'][0][0])).".png"
            ]);

            // PIVOT: SETIAP LESSON HANYA PUNYA HURUF UTAMA
            DB::table("lesson_letters")->insert([
                "lesson_id" => $lesson->id,
                "letter_id" => $letter->id,
                "order"     => 1,
            ]);

            // ============================
            // 5. BUAT 4 KATA BENDA
            // ============================
            foreach ($data["words"] as $w) {
                LessonWord::create([
                    "lesson_id"   => $lesson->id,
                    "word_romaji" => $w[0],
                    "word_kana"   => $w[1],
                    "meaning"     => $w[2],
                    "image"       => str_replace(" ", "_", strtolower($w[0])).".png",
                    "audio"       => str_replace(" ", "_", strtolower($w[0])).".mp3",
                ]);
            }

            // ============================
            // 6. SLIDE INTRO (Slide 1)
            // ============================
            Slide::create([
                "lesson_id"    => $lesson->id,
                "slide_number" => 1,
                "content"      => json_encode([
                    "title"     => "Huruf {$romaji}",
                    "kana"      => $data["kana"],
                    "romaji"    => $romaji,
                    "image"     => "{$romaji}.png",
                    "examples"  => array_map(fn($w) => [
                        "word"    => $w[0],
                        "kana"    => $w[1],
                        "meaning" => $w[2],
                        "image"   => str_replace(" ", "_", strtolower($w[0])).".png"
                    ], $data["words"])
                ])
            ]);

            // ============================
            // 7. SLIDE DRAG-DROP (Slide 2)
            // ============================
            Slide::create([
                "lesson_id"    => $lesson->id,
                "slide_number" => 2,
                "content"      => json_encode([
                    "type"    => "drag-drop",
                    "letter"  => $romaji,
                    "words"   => array_column($data["words"], 0)
                ])
            ]);
        }
    }
}