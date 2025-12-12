<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class CardController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'level_id' => 'required|exists:levels,id',
        ]);

        $uuid = Str::uuid()->toString();

        $card = Card::create([
            'uuid' => $uuid,
            'level_id' => $request->level_id,
        ]);

        $ip = "192.168.5.136"; // IP LAN kamu
        $port = "8000";

        $url = "http://{$ip}:{$port}/card/" . $uuid;

        $qr = QrCode::size(250)->generate($url);

        return view('cards.show', compact('card', 'qr', 'url'));
    }


    // fungsi yang sudah kamu punya
    public function openCard($uuid)
    {
        // Cek UUID
        $card = Card::where('uuid', $uuid)->firstOrFail();

        // Setelah UUID valid → langsung ke halaman list level
        return redirect('/level');
    }




    public function debugQR()
    {
        $ip = "192.168.5.136"; // IP LAN
        $port = "8000";

        $levels = [1, 2, 3, 4];
        $output = "<h2>QR Code untuk Level 1 - 4</h2>";

        foreach ($levels as $level_id) {

            $uuid = Str::uuid()->toString();

            // Simpan kartu ke database
            Card::create([
                'uuid' => $uuid,
                'level_id' => $level_id,
            ]);

            $url = "http://{$ip}:{$port}/card/" . $uuid;

            $qr = QrCode::size(250)->generate($url);

            // Tambah ke tampilan HTML
            $output .= "
            <div style='margin-bottom: 40px; border-bottom:1px solid #ccc; padding-bottom:20px;'>
                <h3>Level {$level_id}</h3>
                <div>{$qr}</div>
                <p><strong>URL:</strong> {$url}</p>
                <p><strong>UUID:</strong> {$uuid}</p>
            </div>
        ";
        }

        return $output;
    }



}
