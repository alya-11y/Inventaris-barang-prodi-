<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Admin selalu punya akses ke semua menu yang di-middleware role
        if (auth()->user()->role == 'admin') {
            return $next($request);
        }

        // Jika user biasa tapi minta akses admin, maka 403
        if (auth()->user()->role != $role) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}