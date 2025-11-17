<?php
// ... (code di atas)
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('tahun'); // Contoh: 2023 - Sekarang
            $table->string('institusi');
            $table->string('jurusan');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }
    // ... (code di bawah)
};