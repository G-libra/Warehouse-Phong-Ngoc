<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Tiny file logger — no external dependency needed for this project's scale.
 * Writes one line per entry to storage/logs/app.log (created if missing).
 */
final class Logger
{
    private static function path(): string
    {
        return dirname(__DIR__, 2) . '/storage/logs/app.log';
    }

    private static function write(string $level, string $message): void
    {
        $line = sprintf('[%s] %s: %s%s', date('Y-m-d H:i:s'), $level, $message, PHP_EOL);
        $path = self::path();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);
    }

    public static function info(string $message): void
    {
        self::write('INFO', $message);
    }

    public static function warning(string $message): void
    {
        self::write('WARNING', $message);
    }

    public static function error(string $message): void
    {
        self::write('ERROR', $message);
    }

    public static function exception(\Throwable $e): void
    {
        $message = $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();

        self::write('EXCEPTION', $message);

        error_log('[EXCEPTION] ' . $message);
    }
}
