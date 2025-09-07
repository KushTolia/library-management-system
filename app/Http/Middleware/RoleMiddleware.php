<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware checks if the authenticated user has the required role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $roleId The role ID to check for (1=Admin, 2=Librarian, 3=Member).
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, int $roleId): Response
    {
        if (!Auth::check()) {
            // FIX: Redirect to a named route instead of a hardcoded URL.
            return redirect()->route('sign-in');
        }

        $user = Auth::user();

        if ($user->role_id == $roleId) {
            return $next($request);
        }

        abort(403, 'Unauthorized Action');
    }
}