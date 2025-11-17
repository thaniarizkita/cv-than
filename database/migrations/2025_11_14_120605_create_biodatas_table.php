<?php
// ... (Bagian atas file)
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biodata', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('jabatan');
            $table->text('deskripsi_singkat');
            // PASTIKAN DUA BARIS INI ADA
            $table->string('tempat_lahir'); 
            $table->date('tanggal_lahir');  
            // ---
            $table->string('email')->unique();
            $table->string('telepon');
            $table->string('alamat');
            $table->string('link_foto');
            $table->timestamps();
        });
    }
    // ...
};