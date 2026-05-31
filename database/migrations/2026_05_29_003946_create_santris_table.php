<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();

            // Identitas siswa
            $table->string('nisn')->unique();
            $table->string('nama');

            // Kelas
            $table->string('kelas')->nullable();

            // Validasi login
            $table->date('tanggal_lahir')->nullable();

            // Status kelulusan
            $table->enum('status', ['LULUS', 'TIDAK LULUS']);

            // Ranking siswa
            $table->integer('ranking')->nullable();

            // Nilai rata-rata
            $table->decimal('nilai_rata_rata', 5, 2)->nullable();

            // Predikat
            $table->string('predikat')->nullable();

            // Pesan tambahan
            $table->text('pesan')->nullable();

            // Foto siswa
            $table->string('foto')->nullable();

            // Tahun ajaran
            $table->string('tahun_ajaran')->nullable();

            // QR Verifikasi
            $table->string('qr_code')->nullable();

            $table->timestamps();

            // Optimasi pencarian
            $table->index('nisn');
            $table->index('status');
            $table->index('ranking');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
