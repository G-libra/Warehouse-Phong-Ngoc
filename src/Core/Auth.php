<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/**
 * Holds the current user for the lifetime of one PHP request.
 *
 * AuthMiddleware normally populates this value before controllers
 * and views run. Public pages may not use AuthMiddleware, so Auth::user()
 * also performs a lazy lookup from the JWT cookie when needed.
 */
final class Auth
{
    private static ?array $currentUser = null;

    private static bool $resolved = false;

    public static function setCurrentUser(?array $user): void
    {
        self::$currentUser = $user;
        self::$resolved = true;
    }

    public static function user(): ?array
    {
        if (!self::$resolved) {
            self::resolveFromCookie();
        }

        return self::$currentUser;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(array $roles): bool
    {
        $user = self::user();

        return $user !== null
            && in_array(
                $user['role'] ?? null,
                $roles,
                true
            );
    }

    /**
     * Verify username/password against the users table.
     * Returns the user row (without password_hash) on success, null otherwise.
     */
    public static function attempt(
        string $username,
        string $password
    ): ?array {
        $user = User::findByUsername($username);

        if (
            !$user
            || ($user['status'] ?? null) !== 'active'
        ) {
            return null;
        }

        if (
            !password_verify(
                $password,
                $user['password_hash']
            )
        ) {
            return null;
        }

        unset($user['password_hash']);

        return $user;
    }

    public static function issueTokenFor(
        array $user
    ): string {
        return JWT::issue([
            'sub' =>
                $user['id'],

            'username' =>
                $user['username'],

            'role' =>
                $user['role'],

            'name' =>
                $user['full_name'],
        ]);
    }

    /**
     * Resolve the current user from the JWT cookie for public pages.
     *
     * This does not replace AuthMiddleware. Middleware remains responsible
     * for rejecting protected requests, CSRF checks and access control.
     *
     * If the cookie is missing, invalid, expired, or points to an inactive
     * user, the request is simply treated as a guest.
     */
    private static function resolveFromCookie(): void
    {
        self::$resolved = true;
        self::$currentUser = null;

        try {
            $config = Config::all();

            $cookieName =
                (string) (
                    $config['auth']['cookie_name']
                    ?? ''
                );

            if ($cookieName === '') {
                return;
            }

            $token =
                $_COOKIE[$cookieName]
                ?? '';

            if (
                !is_string($token)
                || $token === ''
            ) {
                return;
            }

            $claims =
                JWT::verify($token);

            if (
                !is_array($claims)
                || !isset($claims['sub'])
            ) {
                return;
            }

            $user =
                User::find(
                    (int) $claims['sub']
                );

            if (
                !$user
                || ($user['status'] ?? null)
                    !== 'active'
            ) {
                return;
            }

            unset(
                $user['password_hash']
            );

            self::$currentUser =
                $user;

        } catch (\Throwable $e) {

            /*
             * Public pages must remain usable as guest even if
             * an old/corrupt token is present.
             *
             * Protected requests are still enforced by AuthMiddleware.
             */
            self::$currentUser = null;
        }
    }
}