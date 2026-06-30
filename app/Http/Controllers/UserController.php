<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        if (session('role') !== 'pimpinan') {
            abort(403, 'Hanya Pimpinan yang dapat mengelola user.');
        }
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $users = $query->latest('user_id')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50',
            'username' => 'required|string|max:30|unique:users,username',
            'password' => 'required|string|min:3',
            'role' => 'required|in:akuntansi,logistik,pimpinan',
            'aktif' => 'required|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', '✅ User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50',
            'username' => 'required|string|max:30|unique:users,username,' . $user->user_id . ',user_id',
            'password' => 'nullable|string|min:3',
            'role' => 'required|in:akuntansi,logistik,pimpinan',
            'aktif' => 'required|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', '✅ User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->user_id == session('user_id')) {
            return back()->with('error', '❌ Tidak bisa menghapus akun sendiri!');
        }

        $user->update(['aktif' => 0]);

        return redirect()->route('users.index')
            ->with('success', '✅ User dinonaktifkan!');
    }
}
