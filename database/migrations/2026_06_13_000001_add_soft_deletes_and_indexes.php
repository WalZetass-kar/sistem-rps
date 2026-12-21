<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
            $table->index('role');
            $table->index('prodi_id');
        });

        Schema::table('rps', function (Blueprint $table) {
            $table->softDeletes();
            $table->index('status');
            $table->index('is_archived');
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['role']);
            $table->dropIndex(['prodi_id']);
        });

        Schema::table('rps', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
            $table->dropIndex(['is_archived']);
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
