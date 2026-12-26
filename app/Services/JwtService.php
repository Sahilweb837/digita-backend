<?php

namespace App\Services;

use RuntimeException;

/**
 * Lightweight HS256 JWT service (no external dependency required).
 * In production, set JWT_SECRET in .env to a 64-byte random string.
 */
class JwtService
{
    private string $secret;
    private int $ttlSeconds;

    public function __construct()
    {
        $this->secret = (string) env('JWT_SECRET', env('APP_KEY', 'change-me-in-env'));
        if (strlen($this->secret) < 16) {
            throw new RuntimeException('JWT_SECRET must be at least 16 characters.');
        }
        $this->ttlSeconds = (int) env('JWT_TTL_SECONDS', 60 * 60 * 24 * 7); // 7 days
    }

    public function generateToken(array $claims): string
    {
        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $now = time();
        $payload = $this->base64UrlEncode(json_encode(array_merge($claims, [
            'iat' => $now,
            'exp' => $now + $this->ttlSeconds,
        ])));

        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", $this->secret, true)
        );

        return "{$header}.{$payload}.{$signature}";
    }

    public function verifyToken(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;
        $expected = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", $this->secret, true)
        );

        // Constant-time comparison prevents timing attacks
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $decoded = json_decode($this->base64UrlDecode($payload), true);
        if (!is_array($decoded)) {
            return null;
        }

        if (($decoded['exp'] ?? 0) < time()) {
            return null;
        }

        return $decoded;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
