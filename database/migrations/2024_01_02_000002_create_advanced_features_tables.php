<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Templates RPS
        Schema::create('templates_rps', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template');
            $table->text('header_template')->nullable();
            $table->text('footer_template')->nullable();
            $table->string('logo')->nullable();
            $table->unsignedTinyInteger('ukuran_font')->default(10);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // Document Numbers
        Schema::create('document_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('format_nomor')->default('RPS/{PRODI}/{TAHUN}/{NO}');
            $table->unsignedInteger('nomor_terakhir')->default(0);
            $table->year('tahun');
            $table->foreignId('prodi_id')->constrained('program_studi');
            $table->timestamps();
            $table->unique(['tahun', 'prodi_id']);
        });

        // Digital Signatures
        Schema::create('digital_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_ttd');
            $table->timestamps();
        });

        // Backup Histories
        Schema::create('backup_histories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_file');
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->enum('tipe_backup', ['manual', 'otomatis'])->default('manual');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Alter RPS: drop text cpl/cpmk/sub_cpmk, add kurikulum_id & nomor_dokumen
        Schema::table('rps', function (Blueprint $table) {
            $table->dropColumn(['cpl', 'cpmk', 'sub_cpmk']);
            $table->foreignId('kurikulum_id')->nullable()->after('prodi_id')->constrained('kurikulum')->nullOnDelete();
            $table->string('nomor_dokumen', 50)->nullable()->after('kode_rps');
        });
    }

    public function down(): void
    {
        Schema::table('rps', function (Blueprint $table) {
            $table->dropForeign(['kurikulum_id']);
            $table->dropColumn(['kurikulum_id', 'nomor_dokumen']);
            $table->text('cpl')->nullable();
            $table->text('cpmk')->nullable();
            $table->text('sub_cpmk')->nullable();
        });
        Schema::dropIfExists('backup_histories');
        Schema::dropIfExists('digital_signatures');
        Schema::dropIfExists('document_numbers');
        Schema::dropIfExists('templates_rps');
    }
};
