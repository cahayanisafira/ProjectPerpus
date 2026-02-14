<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
    $table->id();

    $table->foreignId('siswa_id')
        ->constrained('siswa')
        ->cascadeOnDelete();

    $table->foreignId('buku_id')
        ->constrained('buku')
        ->cascadeOnDelete();

    $table->dateTime('tanggal_pinjam');
    $table->enum('status', ['dipinjam', 'dikembalikan']);

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
