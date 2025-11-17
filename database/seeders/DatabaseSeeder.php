<?php
// database/seeders/DatabaseSeeder.php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Untuk mendapatkan timestamp saat ini

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mendapatkan timestamp saat ini
        $now = Carbon::now();

        // 1. Bersihkan Data Lama (truncate)
        // Gunakan DB::table() untuk menjamin pembersihan
        DB::table('biodata')->truncate();
        DB::table('pendidikan')->truncate();
        DB::table('pengalaman')->truncate();
        DB::table('keahlian')->truncate();

        // 2. BIODATA
        // Menggunakan DB::table()->insert() dan mencantumkan semua kolom, termasuk timestamps
        DB::table('biodata')->insert([
            'nama_lengkap' => 'Thania Rizkita',
            'jabatan' => 'Mahasiswa Teknik Informatika | Web Developer',
            'deskripsi_singkat' => 'Saya seorang mahasiswa yang antusias, berfokus pada pengembangan web dengan PHP/Laravel. Selalu siap belajar dan berkontribusi dalam tim.',
            'tempat_lahir' => 'Sukabumi', 
            'tanggal_lahir' => '2004-12-12', 
            'email' => 'thaniarizkita123@gmail.com',
            'telepon' => '+62 898-9298-565',
            'alamat' => 'Sukabumi, Jawa Barat',
            'link_foto' => 'profile.jpg',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. PENDIDIKAN
        DB::table('pendidikan')->insert([
            [ 
                'tahun' => '2023 – Sekarang', 'institusi' => 'Universitas Muhammadiyah Sukabumi', 
                'jurusan' => 'Program Studi Teknik Informatika (S1)', 
                'deskripsi' => 'Fokus pada pemrograman backend dan pengembangan sistem informasi berbasis web.',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [ 
                'tahun' => '2020 – 2023', 'institusi' => 'SMA Negeri 4 Sukabumi', 
                'jurusan' => 'Jurusan Ilmu Pengetahuan Alam (IPA)', 
                'deskripsi' => 'Penguatan dasar sains dan matematika.',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // 4. PENGALAMAN ORGANISASI
        DB::table('pengalaman')->insert([
            [ 
                'periode' => '2025 – 2026', 'organisasi' => 'Badan Eksekutif Mahasiswa (BEM) FST', 
                'jabatan' => 'Sekretaris Umum', 
                'tugas_utama' => 'Administrasi surat-menyurat dan pengarsipan dokumen.',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [ 
                'periode' => '2024 – 2025', 'organisasi' => 'Himpunan Mahasiswa Informatika (HMIF)', 
                'jabatan' => 'Bidang Hubungan Masyarakat Eksternal', 
                'tugas_utama' => 'Menjalin komunikasi dengan pihak eksternal.',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // 5. KEAHLIAN
        DB::table('keahlian')->insert([
            [ 'nama_skill' => 'PHP (Laravel)', 'level' => 85, 'kategori' => 'Programming', 'created_at' => $now, 'updated_at' => $now ],
            [ 'nama_skill' => 'Bootstrap & Responsive Design', 'level' => 90, 'kategori' => 'Programming', 'created_at' => $now, 'updated_at' => $now ],
            [ 'nama_skill' => 'MySQL/Database', 'level' => 80, 'kategori' => 'Programming', 'created_at' => $now, 'updated_at' => $now ],
        ]);
    }
}