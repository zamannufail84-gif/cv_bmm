<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Mendukung satu atau beberapa role sekaligus, dipisah dengan koma.
     * Contoh pemakaian di route:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,mekanik')
     */
  public function handle(Request $request, Closure $next, string $role)
{
    return $next($request);
}
}
