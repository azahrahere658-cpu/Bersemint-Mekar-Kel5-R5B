<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Alias: 'admin'. Pasang pada semua rute /admin/*.
 *  - belum login        → redirect ke /admin/login (JSON: 401)
 *  - login tapi bukan admin → 403
 * Role dibaca dari database pada setiap request, jadi mencabut role admin langsung berlaku.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('admin.login'));
        }

        if ($user->role !== User::ROLE_ADMIN) {
            abort(403, 'Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
