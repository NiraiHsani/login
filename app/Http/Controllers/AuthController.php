<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari user (case-insensitive)
        $user = User::whereRaw('LOWER(username) = ?', [strtolower($request->username)])
                    ->where('aktif', 1)
                    ->first();

        // Debug: Log untuk troubleshooting
        \Log::info('Login attempt:', [
            'username' => $request->username,
            'user_found' => $user ? 'Yes' : 'No',
            'password_in_db' => $user ? substr($user->password, 0, 20) . '...' : 'N/A',
            'password_length' => $user ? strlen($user->password) : 0,
        ]);

        if (!$user) {
            return back()
                ->withErrors(['username' => 'Username tidak ditemukan atau akun tidak aktif'])
                ->withInput();
        }

        // Cek apakah password di-hash
        if (str_starts_with($user->password, '$2y$')) {
            // Password sudah di-hash
            $passwordValid = Hash::check($request->password, $user->password);
            
            \Log::info('Password check (hashed):', [
                'valid' => $passwordValid,
            ]);
        } else {
            // Password masih plain text
            $passwordValid = ($request->password === $user->password);
            
            \Log::info('Password check (plain):', [
                'valid' => $passwordValid,
            ]);
        }

        if (!$passwordValid) {
            return back()
                ->withErrors(['password' => 'Password salah. Pastikan password: 123'])
                ->withInput();
        }

        // Set session
        session([
            'user_id' => $user->user_id,
            'username' => $user->username,
            'nama' => $user->nama,
            'role' => $user->role,
            'last_activity' => time(),
        ]);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . $user->nama);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}