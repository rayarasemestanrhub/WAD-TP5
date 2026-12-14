<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($roles !== []) {
            $userRole = strtolower(trim($user->role ?? ''));
            $allowedRoles = array_map(fn ($r) => strtolower(trim($r)), $roles);

            if (! in_array($userRole, $allowedRoles, true)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akses ditolak. Akun kamu nggak punya izin.',
                    ], Response::HTTP_FORBIDDEN);
                }

                abort(Response::HTTP_FORBIDDEN, 'Akses ditolak.');
            }
        }

        return $next($request);
    }
}