<?php

declare(strict_types=1);

namespace App\Core;

/**
 * NOTE: authentication state lives in the JWT cookie, not here.
 * This class only stores short-lived UI concerns:
 * flash messages + CSRF token + password reset state.
 */
final class Session
{
    public static function start(): void
    {
        if (
            session_status()
            !== PHP_SESSION_ACTIVE
        ) {
            $secure =
                !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off';

            session_set_cookie_params([
                'lifetime' =>
                    0,

                'path' =>
                    '/',

                'domain' =>
                    '',

                'secure' =>
                    $secure,

                'httponly' =>
                    true,

                'samesite' =>
                    'Lax',
            ]);

            session_start();
        }
    }

    public static function flash(
        string $type,
        string $message
    ): void {
        self::start();

        $_SESSION['_flash'][$type][] =
            $message;
    }

    /**
     * Returns and clears all flash messages,
     * grouped by type (success/error/info).
     */
    public static function pullFlash(): array
    {
        self::start();

        $flash =
            $_SESSION['_flash']
            ?? [];

        unset(
            $_SESSION['_flash']
        );

        return $flash;
    }

    public static function get(
        string $key,
        mixed $default = null
    ): mixed {
        self::start();

        return $_SESSION[$key]
            ?? $default;
    }

    public static function set(
        string $key,
        mixed $value
    ): void {
        self::start();

        $_SESSION[$key] =
            $value;
    }

    public static function remove(
        string $key
    ): void {
        self::start();

        unset(
            $_SESSION[$key]
        );
    }
}