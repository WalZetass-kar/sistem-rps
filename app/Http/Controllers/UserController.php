<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\ActivityLog;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('prodi');
        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        if ($request->filled('role')) $query->where('role', $request->role);
        $users = $query->paginate(15)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $prodi = ProgramStudi::all();
        return view('users.create', compact('prodi'));
    }

    public function store(UserRequest $request)
    {
        User::create($request->validated());
        ActivityLog::log('Tambah User', "User {$request->email} ditambahkan");
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $prodi = ProgramStudi::all();
        return view('users.edit', compact('user', 'prodi'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }
        $user->update($data);
        ActivityLog::log('Edit User', "User {$user->email} diperbarui");
        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');
        $email = $user->email;
        $user->delete();
        ActivityLog::log('Hapus User', "User {$email} dihapus");
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
