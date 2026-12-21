<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'role', 'prodi_id', 'status'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function dosen() { return $this->hasOne(Dosen::class); }
    public function mahasiswa() { return $this->hasOne(Mahasiswa::class); }
    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }
    public function digitalSignature() { return $this->hasOne(DigitalSignature::class); }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdminProdi(): bool { return $this->role === 'admin_prodi'; }
    public function isDosen(): bool { return $this->role === 'dosen'; }
    public function isMahasiswa(): bool { return $this->role === 'mahasiswa'; }

    public function isInProdi(?int $prodiId): bool
    {
        return $prodiId !== null && (int) $this->prodi_id === (int) $prodiId;
    }

    public function canManageScopedProdi(?int $prodiId): bool
    {
        return $this->isSuperAdmin() || ($this->isAdminProdi() && $this->isInProdi($prodiId));
    }

    public function canAccessRps(Rps $rps): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->isAdminProdi()) {
            return $this->isInProdi($rps->prodi_id);
        }

        if ($this->isDosen()) {
            return $rps->dosen_id === $this->dosen?->id;
        }

        if ($this->isMahasiswa()) {
            return $rps->status === 'disetujui' && $rps->prodi_id === $this->mahasiswa?->prodi_id;
        }

        return false;
    }

    public function canViewRpsWorkflow(Rps $rps): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->isAdminProdi()) {
            return $this->isInProdi($rps->prodi_id);
        }

        return $this->isDosen() && $rps->dosen_id === $this->dosen?->id;
    }

    public function canEditRps(Rps $rps): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->isDosen()
            && $rps->dosen_id === $this->dosen?->id
            && in_array($rps->status, ['draft', 'revisi'], true);
    }

    public function canDuplicateRps(Rps $rps): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->isDosen() && $rps->dosen_id === $this->dosen?->id;
    }

    public function canReviewRps(Rps $rps): bool
    {
        return $this->isSuperAdmin() || ($this->isAdminProdi() && $this->isInProdi($rps->prodi_id));
    }

    public function hasPermission(string $slug): bool
    {
        static $cache = [];
        $key = $this->role . ':' . $slug;
        if (!isset($cache[$key])) {
            $cache[$key] = \App\Models\Permission::join('role_permissions', 'permissions.id', '=', 'role_permissions.permission_id')
                ->where('role_permissions.role', $this->role)
                ->where('permissions.slug', $slug)
                ->exists();
        }
        return $cache[$key];
    }
}
