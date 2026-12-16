<?php

declare(strict_types=1);

namespace App\Core;

/**
 * config/config.php is loaded from many places (Database, JWT, View,
 * AuthMiddleware, several controllers). A plain `require` would redeclare
 * the global env() helper on the 2nd call (fatal error); `require_once`
 * avoids the fatal but returns `true` (not the array) on every call after
 * the first. This singleton loads the file exactly once and hands back
 * the same cached array every time.
 */
final class Config
{
    private static ?array $data = null;

    public static function all(): array
    {
        if (self::$data === null) {
            self::$data = require dirname(__DIR__, 2) . '/config/config.php';
        }
        return self::$data;
    }

    public static function get(string $dotKey, mixed $default = null): mixed
    {
        $value = self::all();
        foreach (explode('.', $dotKey) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
