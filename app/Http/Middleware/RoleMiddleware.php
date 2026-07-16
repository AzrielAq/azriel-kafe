<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Mendukung multiple roles dipisah koma, contoh:
     *   ->middleware('role:vendor')
     *   ->middleware('role:vendor,karyawan')   // vendor ATAU karyawan boleh akses
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! \Illuminate\Support\Facades\Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = \Illuminate\Support\Facades\Auth::user()->role;

        // Super admin bisa akses semua
        if ($userRole === 'admin') {
            return $next($request);
        }

        if (! in_array($userRole, $roles, true)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk halaman ini. Role Anda: ' . $userRole);
        }

        return $next($request);
    }
}