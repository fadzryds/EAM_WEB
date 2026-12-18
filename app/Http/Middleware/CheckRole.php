<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        if (!$request->user()) {
            return redirect()->route('login');
        }

        $userRole = $request->user()->role;

        if (
            !$userRole instanceof UserRole ||
            !in_array($userRole->value, $roles, true)
        ) {
            abort(403, 'Kamu tidak memiliki izin mengakses halaman ini.');
        }

        return $next($request);
    }
}