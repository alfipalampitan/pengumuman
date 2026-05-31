<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Santri;

class SantriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Santri::create([
            'nisn' => '1234567890',
            'nama' => 'Ahmad Ridha',
            'kelas' => 'IX A',
            'tanggal_lahir' => '2010-01-10',
            'status' => 'LULUS',
            'ranking' => 1,
            'nilai_rata_rata' => 95.50,
            'predikat' => 'Sangat Baik',
            'pesan' => 'Selamat atas kelulusan anda dan semoga sukses.',
            'tahun_ajaran' => '2025/2026',
        ]);

        Santri::create([
            'nisn' => '1234567891',
            'nama' => 'Siti Aisyah',
            'kelas' => 'IX B',
            'tanggal_lahir' => '2010-03-15',
            'status' => 'LULUS',
            'ranking' => 2,
            'nilai_rata_rata' => 93.20,
            'predikat' => 'Sangat Baik',
            'pesan' => 'Teruslah belajar dan gapai cita-citamu.',
            'tahun_ajaran' => '2025/2026',
        ]);

        Santri::create([
            'nisn' => '1234567892',
            'nama' => 'Muhammad Rizki',
            'kelas' => 'IX C',
            'tanggal_lahir' => '2010-05-20',
            'status' => 'TIDAK LULUS',
            'ranking' => null,
            'nilai_rata_rata' => 65.00,
            'predikat' => 'Cukup',
            'pesan' => 'Tetap semangat dan jangan menyerah.',
            'tahun_ajaran' => '2025/2026',
        ]);
    }
}