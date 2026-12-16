<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    private const SESSION_KEY = '_csrf_token';
    private const LEGACY_SESSION_KEY = '_csrf';

    public static function token(): string
    {
        Session::start();

        if (empty($_SESSION[self::SESSION_KEY])) {
            if (!empty($_SESSION[self::LEGACY_SESSION_KEY])) {
                $_SESSION[self::SESSION_KEY] = (string) $_SESSION[self::LEGACY_SESSION_KEY];
            } else {
                $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
            }
        }

        $_SESSION[self::LEGACY_SESSION_KEY] = $_SESSION[self::SESSION_KEY];

        return (string) $_SESSION[self::SESSION_KEY];
    }

    public static function verify(?string $submittedToken): bool
    {
        Session::start();

        if (!$submittedToken) {
            return false;
        }

        $real = $_SESSION[self::SESSION_KEY] ?? null;

        if (!$real && !empty($_SESSION[self::LEGACY_SESSION_KEY])) {
            $real = $_SESSION[self::LEGACY_SESSION_KEY];
        }

        if (!$real) {
            return false;
        }

        return hash_equals((string) $real, $submittedToken);
    }
}