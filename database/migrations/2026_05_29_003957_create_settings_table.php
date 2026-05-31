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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Status pengumuman
            $table->boolean('is_open')->default(false);

            // Judul website
            $table->string('title')->nullable();

            // Subtitle / deskripsi
            $table->text('subtitle')->nullable();

            // Nama sekolah
            $table->string('school_name')->nullable();

            // Tahun ajaran
            $table->string('tahun_ajaran')->nullable();

            // Logo sekolah
            $table->string('logo')->nullable();

            // Background landing page
            $table->string('background')->nullable();

            // Tanggal pengumuman
            $table->dateTime('announcement_date')->nullable();

            // Pesan lulus
            $table->text('graduation_message')->nullable();

            // Pesan tidak lulus
            $table->text('failed_message')->nullable();

            // Footer website
            $table->string('footer_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
