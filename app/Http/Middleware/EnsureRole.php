<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role = null): Response
    {
        // Check if user is logged in
        if (!session()->has('user')) {
            return redirect()->route('login')->withErrors(['message' => 'Please login first.']);
        }

        // If a specific role is required, check it
        if ($role && session('role') !== $role) {
            // If user is logged in but doesn't have the role
            // For example, role='admin' but user is 'user'
            // We can abort 403 or redirect back
            return redirect()->route('products.index')->withErrors(['message' => 'Unauthorized access.']);
        }

        return $next($request);
    }
}
