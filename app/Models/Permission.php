<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'slug'];

    public function roles()
    {
        return $this->hasMany(RolePermission::class, 'permission_id');
    }

    public static function forRole(string $role): array
    {
        return static::join('role_permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('role_permissions.role', $role)
            ->pluck('permissions.slug')
            ->toArray();
    }
}
