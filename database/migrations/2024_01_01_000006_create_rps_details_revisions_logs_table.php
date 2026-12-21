<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rps_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->text('kemampuan_akhir')->nullable();
            $table->text('materi')->nullable();
            $table->string('metode')->nullable();
            $table->string('waktu')->nullable();
            $table->text('pengalaman_belajar')->nullable();
            $table->text('indikator')->nullable();
            $table->text('kriteria')->nullable();
            $table->decimal('bobot', 5, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('rps_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->text('catatan')->nullable();
            $table->string('status_sebelumnya', 20);
            $table->string('status_baru', 20);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aktivitas');
            $table->text('deskripsi')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('rps_revisions');
        Schema::dropIfExists('rps_details');
    }
};
