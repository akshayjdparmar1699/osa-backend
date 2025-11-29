<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next, $guard = 'admin'): Response
    {
        $user = Auth::guard($guard)->user();

        // Not logged in
        if (!$user) {
            return redirect()->route('admin.login');
        }

        // User inactive
        if ($user->is_active != 1) {
            Auth::guard($guard)->logout();
            return redirect()
                ->route('admin.login')
                ->with('error', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
