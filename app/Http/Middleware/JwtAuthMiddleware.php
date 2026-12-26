<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JwtAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $header = (string) $request->header('Authorization', '');
        if (!str_starts_with($header, 'Bearer ')) {
            return response()->json(['status' => false, 'message' => 'Missing Bearer token'], 401);
        }

        $token = trim(substr($header, 7));
        $payload = (new JwtService())->verifyToken($token);
        if (!$payload || empty($payload['sub'])) {
            return response()->json(['status' => false, 'message' => 'Invalid or expired token'], 401);
        }

        // Parameterized lookup prevents SQL injection
        $user = DB::table('users')
            ->select('id', 'name', 'email', 'role', 'is_active')
            ->where('id', (int) $payload['sub'])
            ->first();

        if (!$user || !$user->is_active) {
            return response()->json(['status' => false, 'message' => 'Account disabled or not found'], 403);
        }

        $request->attributes->set('auth_user', $user);
        return $next($request);
    }
}
