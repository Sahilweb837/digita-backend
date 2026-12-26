<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Secure Multi-User Authentication API (JWT + Bcrypt/Argon2 + Rate Limiting + Parameterized SQL).
 */
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128'],
        ]);

        // Always force lowest privilege role on public registration
        $userId = DB::table('users')->insertGetId([
            'name' => strip_tags(trim($validated['name'])),
            'email' => Str::lower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $token = (new JwtService())->generateToken([
            'sub' => $userId,
            'role' => 'user',
        ]);

        return response()->json([
            'status' => true,
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $userId,
                'name' => strip_tags(trim($validated['name'])),
                'email' => Str::lower(trim($validated['email'])),
                'role' => 'user',
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $throttleKey = 'api-login:' . $email . '|' . $request->ip();

        // Brute-force protection: max 5 attempts per minute
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return response()->json([
                'status' => false,
                'message' => 'Too many login attempts. Please try again in 60 seconds.',
            ], 429);
        }

        // Strict parameterized query — immune to SQL injection
        $user = DB::table('users')->where('email', $email)->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'status' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json(['status' => false, 'message' => 'Account disabled.'], 403);
        }

        RateLimiter::clear($throttleKey);

        $token = (new JwtService())->generateToken([
            'sub' => $user->id,
            'role' => $user->role,
        ]);

        return response()->json([
            'status' => true,
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'user' => $request->attributes->get('auth_user'),
        ]);
    }
}
