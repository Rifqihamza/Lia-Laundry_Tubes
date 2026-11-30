<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Unauthenticated'
                    ],
                    401
                );
            }
            return redirect()->route('login');
        }

        if (!in_array(!Auth::user()->role, $roles)) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak, Role anda tidak memiliki izin untuk aksi ini.'
                ], 403);
            }
            abort(403, 'Maaf, akun Anda tidak memiliki izin untuk membuka halaman ini.');
        }
        return $next($request);
    }
}
