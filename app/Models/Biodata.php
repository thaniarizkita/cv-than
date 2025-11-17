<?php
// app/Models/Biodata.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    // Menggunakan nama tabel 'biodata' (tunggal)
    protected $table = 'biodata'; 

    protected $fillable = [
        'nama_lengkap',
        'jabatan',
        'deskripsi_singkat',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'telepon',
        'alamat',
        'link_foto',
    ];
}