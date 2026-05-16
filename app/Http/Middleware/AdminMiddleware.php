<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 * Restricts access to routes only for users with role = 'admin'.
 * Registered in bootstrap/app.php as a named middleware alias 'admin'.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and is an admin
        if (!$request->user() || !$request->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
