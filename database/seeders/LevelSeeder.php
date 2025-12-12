<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('levels')->insert([
            ['name' => 'Dasar', 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Menengah', 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Tambah level lain jika perlu
        ]);
    }
}
