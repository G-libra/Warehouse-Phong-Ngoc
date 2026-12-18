<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/**
 * Singleton PDO connection. Always uses prepared statements — never
 * build SQL by concatenating user input.
 */
final class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function connection(): PDO
    {
        if (self::$instance === null) {
            $config = Config::all();
            $db = $config['db'];

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $db['host'],
                $db['port'],
                $db['database'],
                $db['charset']
            );

        try {
            $options = [
                PDO::ATTR_ERRMODE           => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Enable TLS for TiDB Cloud
            if (!empty($db['ssl_ca'])) {
                if (!is_file($db['ssl_ca'])) {
                    throw new PDOException('Không tìm thấy CA Certificate.');
                }

                $options[PDO::MYSQL_ATTR_SSL_CA] = $db['ssl_ca'];
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
            }

            self::$instance = new PDO(
                $dsn,
                $db['username'],
                $db['password'],
                $options
            );
        } catch (PDOException $e) {
            $message = 'Database connection failed: ' . $e->getMessage();

            Logger::error($message);
            error_log($message);

            throw new PDOException(
                'Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra cấu hình .env.',
                0,
                $e
            );
        }
        }

        return self::$instance;
    }

    /** Run inside a DB transaction, auto-commit/rollback. */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
