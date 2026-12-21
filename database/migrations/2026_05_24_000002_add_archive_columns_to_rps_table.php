<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rps', function (Blueprint $table) {
            if (!Schema::hasColumn('rps', 'is_archived')) {
                $table->boolean('is_archived')->default(false)->after('approved_by');
            }

            if (!Schema::hasColumn('rps', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->after('is_archived');
            }

            if (!Schema::hasColumn('rps', 'archived_by')) {
                $table->foreignId('archived_by')->nullable()->after('archived_at')
                    ->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rps', function (Blueprint $table) {
            if (Schema::hasColumn('rps', 'archived_by')) {
                $table->dropForeign(['archived_by']);
                $table->dropColumn('archived_by');
            }

            if (Schema::hasColumn('rps', 'archived_at')) {
                $table->dropColumn('archived_at');
            }

            if (Schema::hasColumn('rps', 'is_archived')) {
                $table->dropColumn('is_archived');
            }
        });
    }
};
