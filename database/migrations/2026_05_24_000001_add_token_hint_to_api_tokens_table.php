<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('api_tokens', 'token_hint')) {
            Schema::table('api_tokens', function (Blueprint $table) {
                $table->string('token_hint', 20)->nullable()->after('token');
            });
        }

        DB::table('api_tokens')->orderBy('id')->get()->each(function ($token) {
            $rawToken = (string) $token->token;
            $isSha256 = preg_match('/^[a-f0-9]{64}$/i', $rawToken) === 1;

            DB::table('api_tokens')
                ->where('id', $token->id)
                ->update([
                    'token' => $isSha256 ? $rawToken : hash('sha256', $rawToken),
                    'token_hint' => $token->token_hint ?: $this->makeTokenHint($rawToken, $isSha256),
                ]);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('api_tokens', 'token_hint')) {
            Schema::table('api_tokens', function (Blueprint $table) {
                $table->dropColumn('token_hint');
            });
        }
    }

    private function makeTokenHint(string $token, bool $isSha256): string
    {
        if ($isSha256) {
            return substr($token, 0, 6) . '...legacy';
        }

        return substr($token, 0, 6) . '...' . substr($token, -4);
    }
};
