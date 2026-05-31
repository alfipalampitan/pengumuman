<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'is_open' => true,
            'title' => 'Pengumuman Kelulusan',
            'subtitle' => 'Portal Resmi Pengumuman Kelulusan',
            'school_name' => 'SMP Islam Al Mumtaza',
            'tahun_ajaran' => '2025/2026',
            'graduation_message' => 'Selamat atas kelulusan anda.',
            'failed_message' => 'Tetap semangat dan jangan menyerah.',
            'footer_text' => '© 2026 SMP Islam Al Mumtaza',
        ]);
    }
}