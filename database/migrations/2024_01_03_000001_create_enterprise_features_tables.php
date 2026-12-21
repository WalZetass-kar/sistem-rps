<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Academic Years
        Schema::create('academic_years', function (Blueprint $t) {
            $t->id();
            $t->string('nama_tahun', 20); // e.g. 2025/2026
            $t->enum('semester', ['ganjil', 'genap']);
            $t->boolean('status_aktif')->default(false);
            $t->date('tanggal_mulai')->nullable();
            $t->date('tanggal_selesai')->nullable();
            $t->timestamps();
        });

        // 2. Announcements
        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('judul');
            $t->text('isi');
            $t->enum('kategori', ['akademik', 'deadline', 'sistem', 'semester'])->default('akademik');
            $t->boolean('is_pinned')->default(false);
            $t->boolean('is_active')->default(true);
            $t->string('lampiran')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        // 3. Notifications
        Schema::create('notifications_rps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('judul');
            $t->text('pesan');
            $t->string('tipe', 50)->default('info'); // info, success, warning, danger
            $t->string('url')->nullable();
            $t->boolean('is_read')->default(false);
            $t->timestamps();
        });

        // 4. Approval Steps (template alur approval)
        Schema::create('approval_steps', function (Blueprint $t) {
            $t->id();
            $t->string('nama_step', 100);
            $t->string('role_required', 50); // admin_prodi, kaprodi, wakil_direktur, super_admin
            $t->integer('urutan');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // 5. Approval Histories
        Schema::create('approval_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('approval_step_id')->nullable()->constrained('approval_steps')->nullOnDelete();
            $t->enum('aksi', ['submit', 'approve', 'reject', 'revisi', 'publish']);
            $t->text('catatan')->nullable();
            $t->timestamps();
        });

        // 6. Attachments
        Schema::create('attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('nama_file');
            $t->string('path_file');
            $t->string('mime_type', 100)->nullable();
            $t->unsignedBigInteger('ukuran')->nullable(); // bytes
            $t->enum('kategori', ['sap', 'modul', 'ppt', 'kontrak', 'rubrik', 'lainnya'])->default('lainnya');
            $t->timestamps();
        });

        // 7. Document Versions
        Schema::create('document_versions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->integer('versi');
            $t->string('label', 50)->nullable(); // v1, v2, Final
            $t->json('snapshot_data'); // full RPS data snapshot
            $t->text('catatan_perubahan')->nullable();
            $t->timestamps();
        });

        // 8. Security Logs
        Schema::create('security_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('event', 100); // login_failed, brute_force, role_change, etc.
            $t->string('ip_address', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->json('detail')->nullable();
            $t->timestamps();
        });

        // 9. Themes
        Schema::create('themes', function (Blueprint $t) {
            $t->id();
            $t->string('primary_color', 20)->default('#1e40af');
            $t->string('secondary_color', 20)->default('#f97316');
            $t->string('font_family', 100)->default('Segoe UI');
            $t->string('logo')->nullable();
            $t->string('favicon')->nullable();
            $t->string('hero_image')->nullable();
            $t->string('footer_text')->nullable();
            $t->boolean('dark_mode')->default(false);
            $t->timestamps();
        });

        // 10. AI Histories
        Schema::create('ai_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('rps_id')->nullable()->constrained('rps')->nullOnDelete();
            $t->string('tipe', 50); // generate_cpmk, generate_deskripsi, etc.
            $t->text('prompt');
            $t->longText('hasil');
            $t->string('model', 50)->default('gpt-3.5-turbo');
            $t->timestamps();
        });

        // 11. Plagiarism Reports
        Schema::create('plagiarism_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $t->foreignId('checked_by')->constrained('users')->cascadeOnDelete();
            $t->decimal('similarity_score', 5, 2)->default(0); // percentage
            $t->json('detail_hasil')->nullable();
            $t->enum('status', ['aman', 'peringatan', 'plagiat'])->default('aman');
            $t->timestamps();
        });

        // 12. Reminders
        Schema::create('reminders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('judul');
            $t->text('pesan');
            $t->enum('tipe', ['deadline_rps', 'revisi', 'approval', 'semester_baru', 'custom'])->default('custom');
            $t->enum('channel', ['email', 'dashboard', 'both'])->default('dashboard');
            $t->timestamp('jadwal_kirim');
            $t->boolean('is_sent')->default(false);
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
        });

        // 13. API Logs
        Schema::create('api_logs', function (Blueprint $t) {
            $t->id();
            $t->string('endpoint');
            $t->string('method', 10);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('ip_address', 45)->nullable();
            $t->integer('status_code')->nullable();
            $t->json('request_data')->nullable();
            $t->json('response_data')->nullable();
            $t->float('response_time')->nullable(); // ms
            $t->timestamps();
        });

        // 14. API Settings (for SIAKAD integration)
        Schema::create('api_settings', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 100);
            $t->string('base_url');
            $t->string('api_key')->nullable();
            $t->string('api_secret')->nullable();
            $t->json('headers')->nullable();
            $t->boolean('is_active')->default(false);
            $t->timestamp('last_sync_at')->nullable();
            $t->timestamps();
        });

        // 15. Internal API Tokens
        Schema::create('api_tokens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('nama', 100);
            $t->string('token', 80)->unique();
            $t->json('abilities')->nullable(); // ['rps:read', 'rps:write']
            $t->timestamp('expires_at')->nullable();
            $t->timestamp('last_used_at')->nullable();
            $t->timestamps();
        });

        // 16. Maintenance Settings (single row)
        Schema::create('maintenance_settings', function (Blueprint $t) {
            $t->id();
            $t->boolean('is_active')->default(false);
            $t->string('pesan')->nullable();
            $t->timestamp('jadwal_mulai')->nullable();
            $t->timestamp('jadwal_selesai')->nullable();
            $t->timestamps();
        });

        // Add academic_year_id to rps table
        Schema::table('rps', function (Blueprint $t) {
            $t->foreignId('academic_year_id')->nullable()->after('tahun_akademik')
              ->constrained('academic_years')->nullOnDelete();
            $t->integer('approval_step_current')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('rps', function (Blueprint $t) {
            $t->dropForeignIfExists(['academic_year_id']);
            $t->dropColumnIfExists('academic_year_id');
            $t->dropColumnIfExists('approval_step_current');
        });
        Schema::dropIfExists('maintenance_settings');
        Schema::dropIfExists('api_tokens');
        Schema::dropIfExists('api_settings');
        Schema::dropIfExists('api_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('plagiarism_reports');
        Schema::dropIfExists('ai_histories');
        Schema::dropIfExists('themes');
        Schema::dropIfExists('security_logs');
        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_steps');
        Schema::dropIfExists('notifications_rps');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('academic_years');
    }
};
