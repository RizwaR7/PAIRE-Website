<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    public static function generate(int $userId, string $name, string $role): string
    {
        $secret = env('JWT_SECRET');
        if (!$secret) {
            throw new \RuntimeException('JWT_SECRET tidak ada di .env');
        }

        $payload = [
            'user_id' => $userId,
            'name' => $name,
            'role' => $role,
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24), // 24 jam
        ];

        return JWT::encode($payload, $secret, 'HS256');
    }

    public static function decode(string $token): ?array
    {
        try {
            $secret = env('JWT_SECRET');
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }
}