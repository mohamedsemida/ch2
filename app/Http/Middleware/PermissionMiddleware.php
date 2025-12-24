<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  One or more permissions separated by |
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'You must be logged in to access this page.');
        }

        $permissions = explode('|', $permission);

        foreach ($permissions as $perm) {
            if (auth()->user()->hasPermission(trim($perm))) {
                return $next($request);
            }
        }

        return redirect()->route('profile.show')
            ->with('error', 'Unauthorized access. You do not have the required permissions.');
    }
}
