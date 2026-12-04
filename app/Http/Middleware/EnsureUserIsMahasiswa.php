<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMahasiswa
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (
            !$request->user() ||
            strtolower((string) $request->user()->role) !== 'mahasiswa'
        ) {
            abort(403, 'Anda tidak memiliki akses Mahasiswa.');
        }

        return $next($request);
    }
}
