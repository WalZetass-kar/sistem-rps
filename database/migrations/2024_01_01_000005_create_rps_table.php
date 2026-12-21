<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rps', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rps', 30)->unique();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah');
            $table->foreignId('dosen_id')->constrained('dosen');
            $table->foreignId('prodi_id')->constrained('program_studi');
            $table->string('tahun_akademik', 20);
            $table->unsignedTinyInteger('semester');
            $table->text('deskripsi')->nullable();
            $table->text('cpl')->nullable();
            $table->text('cpmk')->nullable();
            $table->text('sub_cpmk')->nullable();
            $table->text('bahan_kajian')->nullable();
            $table->text('metode_pembelajaran')->nullable();
            $table->text('media_pembelajaran')->nullable();
            $table->text('pengalaman_belajar')->nullable();
            $table->text('kriteria_penilaian')->nullable();
            $table->text('bobot_penilaian')->nullable();
            $table->text('referensi_utama')->nullable();
            $table->text('referensi_pendukung')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'revisi', 'disetujui'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rps');
    }
};
