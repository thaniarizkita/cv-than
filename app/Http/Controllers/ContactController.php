<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $r)
    {
        $nama  = $r->nama;
        $email = $r->email;
        $pesan = $r->pesan;

        // contoh simpan ke file
        file_put_contents(storage_path('logs/pesan.txt'),
            "$nama | $email | $pesan\n",
            FILE_APPEND
        );

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
