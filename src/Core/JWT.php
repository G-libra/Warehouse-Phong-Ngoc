<?php

declare(strict_types=1);

namespace App\Core;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;

/**
 * Wraps firebase/php-jwt. The token is delivered to the browser inside an
 * httpOnly cookie (see AuthController/AuthMiddleware) so it works for both
 * normal page loads (SSR) and fetch() calls without any JS needing to read it.
 */
final class JWT
{
    private static function secret(): string
    {
        $config = Config::all();
        $secret = $config['auth']['jwt_secret'];
        if (empty($secret) || $secret === 'change_this_to_a_64_char_random_hex_string') {
            Logger::warning('JWT_SECRET is not set to a real random value. See .env.example.');
        }
        return (string) $secret;
    }

    /** @param array<string,mixed> $claims */
    public static function issue(array $claims, ?int $ttlSeconds = null): string
    {
        $config = Config::all();
        $ttl = $ttlSeconds ?? $config['auth']['jwt_ttl'];
        $now = time();

        $payload = array_merge($claims, [
            'iat' => $now,
            'exp' => $now + $ttl,
        ]);

        return FirebaseJWT::encode($payload, self::secret(), 'HS256');
    }

    /** @return array<string,mixed>|null null when invalid/expired */
    public static function verify(string $token): ?array
    {
        try {
            $decoded = FirebaseJWT::decode($token, new Key(self::secret(), 'HS256'));
            return (array) $decoded;
        } catch (ExpiredException|SignatureInvalidException|\UnexpectedValueException $e) {
            return null;
        }
    }
}
