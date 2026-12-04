<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsKaprodi
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (
            !$request->user() ||
            strtolower((string) $request->user()->role) !== 'kaprodi'
        ) {
            abort(403, 'Anda tidak memiliki akses Kaprodi.');
        }

        return $next($request);
    }
}