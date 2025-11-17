<?php
// ... (code di atas)
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keahlian', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skill');
            $table->integer('level')->nullable(); // 1-100 untuk progress bar, atau 1-5 untuk rating
            $table->string('kategori')->nullable(); // Contoh: Programming, Bahasa, Desain
            $table->timestamps();
        });
    }
    // ... (code di bawah)
};