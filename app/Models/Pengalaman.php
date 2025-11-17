<?php
// app/Models/Pengalaman.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengalaman extends Model
{
    protected $table = 'pengalaman';

    protected $fillable = [
        'periode',
        'organisasi',
        'jabatan',
        'tugas_utama',
    ];
}