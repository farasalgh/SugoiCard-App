<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\Level;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $level = Level::create([
            "name"  => "Level 1",
            "order" => 1
        ]);
    }
}
