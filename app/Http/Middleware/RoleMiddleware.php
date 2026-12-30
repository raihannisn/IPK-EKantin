<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Cek apakah user sudah login (session aktif)
        if (! Auth::check()) {
            return redirect()->route('login')
            ->with('error', 'Silahkan login terlebih dahulu.');
        }

        $user = Auth::user();

        // 2. Cek apakah akun masih aktif
        if (!$user->is_active) {
            Auth::logout;
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
            ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin.');
        }

        // 3. Cek apakah role user termasuk dalam daftar yang diizinkan
        foreach ($roles as $role) {
            if ($user->hasRole(trim($role))) {
                return $next($request);
            }
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
