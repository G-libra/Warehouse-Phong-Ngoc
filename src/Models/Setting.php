<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Backs the "settings" table (key/value). Not in the original model list,
 * but the Cài đặt (Settings) feature needs somewhere to read/write shop info —
 * see SettingsController and README "Ghi chú bổ sung".
 */
final class Setting
{
    public static function all(): array
    {
        $rows = Database::connection()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[$row['setting_key']] = $row['setting_value'];
        }
        return $out;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $stmt = Database::connection()->prepare('SELECT setting_value FROM settings WHERE setting_key = :key');
        $stmt->execute(['key' => $key]);
        $value = $stmt->fetchColumn();
        return $value === false ? $default : $value;
    }

    public static function set(string $key, ?string $value): void
    {
        Database::connection()->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        )->execute(['key' => $key, 'value' => $value]);
    }

    /** @param array<string,string|null> $data */
    public static function setMany(array $data): void
    {
        Database::transaction(function ($pdo) use ($data) {
            $stmt = $pdo->prepare(
                'INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
            foreach ($data as $key => $value) {
                $stmt->execute(['key' => $key, 'value' => $value]);
            }
        });
    }
}
