<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!session()->has('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek session timeout (48 jam = 172800 detik)
        $lastActivity = session('last_activity', 0);
        if (time() - $lastActivity > 172800) {
            session()->flush();
            return redirect()->route('login')
                ->with('error', 'Session expired (48 jam). Silakan login kembali.');
        }

        // Update last activity
        session(['last_activity' => time()]);

        return $next($request);
    }
}