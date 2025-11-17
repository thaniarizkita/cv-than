<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use App\Models\Pendidikan;
use App\Models\Pengalaman;
use App\Models\Keahlian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // <-- WAJIB
use App\Mail\ContactMail;            // <-- WAJIB

class CvController extends Controller
{
    public function index() 
    {
        $biodata = Biodata::first();
        $pendidikan = Pendidikan::orderBy('tahun', 'desc')->get();
        $pengalaman = Pengalaman::orderBy('periode', 'desc')->get();
        $keahlian = Keahlian::all()->groupBy('kategori');

        return view('cv.index', compact('biodata', 'pendidikan', 'pengalaman', 'keahlian'));
    }

    public function contact()
    {
        $biodata = Biodata::first(); 
        return view('contact', compact('biodata'));
    }

    public function kirimPesan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        Mail::to('thaniarizkita123@gmail.com')->send(
            new ContactMail($request->all())
        );

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}