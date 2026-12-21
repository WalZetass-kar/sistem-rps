<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('campus_settings') && !Schema::hasColumn('campus_settings', 'hero_image')) {
            Schema::table('campus_settings', function (Blueprint $table) {
                $table->string('hero_image')->nullable()->after('logo');
            });
        }

        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('role', 50);
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['role', 'permission_id'], 'role_perm');
            });
        }

        if (!Schema::hasTable('review_comments')) {
            Schema::create('review_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('section', 100)->default('umum');
                $table->text('komentar');
                $table->enum('status', ['open', 'resolved'])->default('open');
                $table->timestamps();
                $table->index('rps_id');
                $table->index('user_id');
            });
        }

        if (!Schema::hasTable('download_logs')) {
            Schema::create('download_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamp('downloaded_at')->nullable()->useCurrent();
                $table->index('rps_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('download_logs')) {
            Schema::drop('download_logs');
        }

        if (Schema::hasTable('review_comments')) {
            Schema::drop('review_comments');
        }

        if (Schema::hasTable('role_permissions')) {
            Schema::drop('role_permissions');
        }

        if (Schema::hasTable('permissions')) {
            Schema::drop('permissions');
        }

        if (Schema::hasTable('campus_settings') && Schema::hasColumn('campus_settings', 'hero_image')) {
            Schema::table('campus_settings', function (Blueprint $table) {
                $table->dropColumn('hero_image');
            });
        }
    }
};
