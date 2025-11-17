<?php
// ... (code di atas)
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengalaman', function (Blueprint $table) {
            $table->id();
            $table->string('periode'); // Contoh: 2024 - 2025
            $table->string('organisasi');
            $table->string('jabatan');
            $table->text('tugas_utama')->nullable();
            $table->timestamps();
        });
    }
    // ... (code di bawah)
};