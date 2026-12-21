<?php

namespace App\Http\Controllers;

use App\Models\Rps;
use App\Models\User;

abstract class Controller
{
    protected function user(): User
    {
        return auth()->user();
    }

    protected function resolveManagedProdiId(?int $prodiId): ?int
    {
        return $this->user()->isAdminProdi() ? $this->user()->prodi_id : $prodiId;
    }

    protected function ensureCanManageProdi(?int $prodiId, string $message = 'Akses prodi ditolak.'): void
    {
        abort_unless($this->user()->canManageScopedProdi($prodiId), 403, $message);
    }

    protected function ensureCanAccessProdi(?int $prodiId, string $message = 'Akses prodi ditolak.'): void
    {
        $user = $this->user();

        abort_unless(
            $user->isSuperAdmin() || $user->isInProdi($prodiId),
            403,
            $message
        );
    }

    protected function ensureCanAccessRps(Rps $rps, string $message = 'Akses RPS ditolak.'): void
    {
        abort_unless($this->user()->canAccessRps($rps), 403, $message);
    }

    protected function ensureCanViewRpsWorkflow(Rps $rps, string $message = 'Akses workflow RPS ditolak.'): void
    {
        abort_unless($this->user()->canViewRpsWorkflow($rps), 403, $message);
    }

    protected function ensureCanEditRps(Rps $rps, string $message = 'RPS tidak dapat diubah.'): void
    {
        abort_unless($this->user()->canEditRps($rps), 403, $message);
    }

    protected function ensureCanDuplicateRps(Rps $rps, string $message = 'RPS tidak dapat diduplikat.'): void
    {
        abort_unless($this->user()->canDuplicateRps($rps), 403, $message);
    }

    protected function ensureCanReviewRps(Rps $rps, string $message = 'Anda tidak dapat mereview RPS ini.'): void
    {
        abort_unless($this->user()->canReviewRps($rps), 403, $message);
    }
}
