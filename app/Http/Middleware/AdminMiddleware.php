<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Ensures only authenticated users with role === 'admin' can access CMS/upload routes.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user() ?? $request->attributes->get('auth_user');
        if (!$user || ($user->role ?? 'user') !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Admin access required'], 403);
            }
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Admin privileges are required to access this panel.',
            ]);
        }

        return $next($request);
    }
}
