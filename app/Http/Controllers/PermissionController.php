<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::all();
        $roles = ['super_admin', 'admin_prodi', 'dosen', 'mahasiswa'];
        $rolePerms = [];
        foreach ($roles as $role) {
            $rolePerms[$role] = DB::table('role_permissions')
                ->where('role', $role)->pluck('permission_id')->toArray();
        }
        return view('permissions.index', compact('permissions', 'roles', 'rolePerms'));
    }

    public function update(Request $request)
    {
        $roles = ['super_admin', 'admin_prodi', 'dosen', 'mahasiswa'];
        DB::transaction(function () use ($roles, $request) {
            foreach ($roles as $role) {
                DB::table('role_permissions')->where('role', $role)->delete();
                $perms = $request->input("perms.{$role}", []);
                foreach ($perms as $permId) {
                    DB::table('role_permissions')->insert([
                        'role'          => $role,
                        'permission_id' => $permId,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }
        });
        return back()->with('success', 'Permission berhasil diperbarui.');
    }
}
