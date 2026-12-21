<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Campus Settings
        Schema::create('campus_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kampus')->default('Politeknik LP3I Pekanbaru');
            $table->string('logo')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('nama_direktur')->nullable();
            $table->string('nama_kaprodi')->nullable();
            $table->text('footer_pdf')->nullable();
            $table->text('header_pdf')->nullable();
            $table->string('tahun_aktif', 20)->nullable();
            $table->timestamps();
        });

        // Kurikulum
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kurikulum', 30)->unique();
            $table->string('nama_kurikulum');
            $table->year('tahun');
            $table->foreignId('prodi_id')->constrained('program_studi');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // CPL
        Schema::create('cpl', function (Blueprint $table) {
            $table->id();
            $table->string('kode_cpl', 20);
            $table->text('deskripsi');
            $table->foreignId('prodi_id')->constrained('program_studi');
            $table->foreignId('kurikulum_id')->nullable()->constrained('kurikulum')->nullOnDelete();
            $table->timestamps();
        });

        // CPMK
        Schema::create('cpmk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_cpmk', 20);
            $table->text('deskripsi');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah');
            $table->foreignId('cpl_id')->nullable()->constrained('cpl')->nullOnDelete();
            $table->timestamps();
        });

        // Sub CPMK
        Schema::create('sub_cpmk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sub_cpmk', 20);
            $table->text('deskripsi');
            $table->foreignId('cpmk_id')->constrained('cpmk')->cascadeOnDelete();
            $table->timestamps();
        });

        // RPS pivot tables
        Schema::create('rps_cpl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->foreignId('cpl_id')->constrained('cpl')->cascadeOnDelete();
        });

        Schema::create('rps_cpmk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->foreignId('cpmk_id')->constrained('cpmk')->cascadeOnDelete();
        });

        Schema::create('rps_sub_cpmk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->foreignId('sub_cpmk_id')->constrained('sub_cpmk')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rps_sub_cpmk');
        Schema::dropIfExists('rps_cpmk');
        Schema::dropIfExists('rps_cpl');
        Schema::dropIfExists('sub_cpmk');
        Schema::dropIfExists('cpmk');
        Schema::dropIfExists('cpl');
        Schema::dropIfExists('kurikulum');
        Schema::dropIfExists('campus_settings');
    }
};
