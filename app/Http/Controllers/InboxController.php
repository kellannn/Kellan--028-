<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InboxController extends Controller
{
   public function index()
    {
        // Data dummy baru yang lebih sesuai dengan desain
        $inboxList = [
            [
                'Pengirim' => 'KPU DKI Jakarta',
                'Subjek' => 'Undangan Pemilu 2024',
                'isi_pesan' => 'Ini adalah detail pesan...', // (tidak terpakai di UI baru, tapi tidak apa-apa)
                'gambar_notif' => 'images/kpu-logo.png', // <-- Ganti nama file gambar
                'is_read' => 0 // 0 = belum dibaca (ada titik merah)
            ],
            [
                'Pengirim' => 'KPU Surabaya',
                'Subjek' => 'Pembaruan Data Pemilih',
                'isi_pesan' => 'Ada pembaruan fitur baru.',
                'gambar_notif' => 'images/kpu-logo.png', // <-- Ganti nama file gambar
                'is_read' => 1 // 1 = sudah dibaca (tidak ada titik merah)
            ],
        ];

        return view('inbox', compact('inboxList'));
    }
}
