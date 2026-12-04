<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDosen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !$request->user() ||
            strtolower((string) $request->user()->role) !== 'dosen'
        ) {
            abort(403, 'Anda tidak memiliki akses Dosen.');
        }

        return $next($request);
    }
}