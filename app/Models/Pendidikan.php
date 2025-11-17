<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    // Ini mengonfirmasi bahwa nama tabel Anda adalah 'pendidikan' (tunggal)
    protected $table = 'pendidikan'; 
    
    // Properti ini tetap wajib meskipun kita pakai DB::table() untuk mengisi data
    // karena Model ini akan dipakai oleh Controller.
    protected $fillable = [
        'tahun', 'institusi', 'jurusan', 'deskripsi',
    ];
}