<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login'); // jika belum login
        }

        $user = Auth::user();

        // cek apakah role user ada dalam daftar role yang diperbolehkan
        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses Ditolak'); // 403 jika role tidak cocok
        }

        return $next($request);
    }
}
