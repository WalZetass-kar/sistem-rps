@extends('layouts.app')
@section('title', 'Manajemen Permission')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center">
            <i class="bi bi-shield-check text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Permission Role</h1>
            <p class="text-sm text-gray-400">Atur hak akses setiap role pengguna</p>
        </div>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <form action="{{ route('permissions.update') }}" method="POST">
            @csrf
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left text-gray-400 font-medium px-6 py-4">Permission</th>
                            @foreach($roles as $role)
                            <th class="text-center text-gray-400 font-medium px-4 py-4">
                                <span class="text-xs">{{ ucfirst(str_replace('_',' ',$role)) }}</span>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $perm)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="px-6 py-3">
                                <div class="text-white text-sm font-medium">{{ $perm->name }}</div>
                                <code class="text-gray-500 text-xs">{{ $perm->slug }}</code>
                            </td>
                            @foreach($roles as $role)
                            <td class="text-center px-4 py-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="perms[{{ $role }}][]"
                                        value="{{ $perm->id }}"
                                        {{ in_array($perm->id, $rolePerms[$role] ?? []) ? 'checked' : '' }}
                                        {{ $role === 'super_admin' ? 'disabled checked' : '' }}
                                        class="sr-only peer">
                                    <div class="w-10 h-5 bg-white/10 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-amber-500 peer-checked:to-orange-500 transition-all duration-300 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:w-4 after:h-4 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                                </label>
                                @if($role === 'super_admin')
                                <input type="hidden" name="perms[super_admin][]" value="{{ $perm->id }}">
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-white/10 flex items-center justify-between">
                <span class="text-xs text-gray-500"><i class="bi bi-info-circle me-1"></i>Super Admin selalu memiliki semua permission.</span>
                <button type="submit" class="bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 text-white font-semibold px-8 py-2.5 rounded-xl shadow-lg shadow-amber-500/25 transition-all duration-300 hover:shadow-amber-500/40">
                    <i class="bi bi-save me-2"></i>Simpan Permission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
