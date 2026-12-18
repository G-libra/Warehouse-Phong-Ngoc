<?php

declare(strict_types=1);

// ---------------------------------------------------------------------
// Loads .env (via vlucas/phpdotenv) and exposes a single config array.
// Do NOT require() this file directly from application code — call
// App\Core\Config::all() instead, which loads it exactly once per
// request and caches the result (this file is only ever require()'d
// from inside Config::all()).
// ---------------------------------------------------------------------

use Dotenv\Dotenv;

$rootPath = dirname(__DIR__);

if (file_exists($rootPath . '/.env')) {
    $dotenv = Dotenv::createImmutable($rootPath);
    $dotenv->load();
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }
        $map = ['true' => true, 'false' => false, 'null' => null, '(empty)' => ''];
        return $map[strtolower((string) $value)] ?? $value;
    }
}

date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh'));

return [
    'app' => [
        'name'  => env('APP_NAME', 'Công Ty TNHH Phong Ngọc'),
        'env'   => env('APP_ENV', 'production'),
        'debug' => (bool) env('APP_DEBUG', false),
        'url'   => rtrim((string) env('APP_URL', 'http://localhost:8080'), '/'),
    ],

    'db' => [
        'host'     => env('DB_HOST', '127.0.0.1'),
        'port'     => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'warehouse_app'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
        'ssl_ca'   => env('DB_SSL_CA', $rootPath . '/certs/ca.pem'),
    ],

    'auth' => [
        'jwt_secret'     => env('JWT_SECRET', ''),
        'jwt_ttl'        => (int) env('JWT_TTL_SECONDS', 28800),
        'cookie_name'    => env('AUTH_COOKIE_NAME', 'auth_token'),
        'cookie_secure'  => (bool) env('AUTH_COOKIE_SECURE', false),
    ],

    'mail' => [
        'host'       => env('MAIL_HOST', ''),
        'port'       => (int) env('MAIL_PORT', 587),
        'username'   => env('MAIL_USERNAME', ''),
        'password'   => env('MAIL_PASSWORD', ''),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from'       => env('MAIL_FROM_ADDRESS', 'no-reply@shop.vn'),
        'from_name'  => env('MAIL_FROM_NAME', 'Công Ty TNHH Phong Ngọc'),
    ],

    'upload' => [
        'max_size_mb' => (int) env('UPLOAD_MAX_SIZE_MB', 2),
        'path'        => $rootPath . '/public/assets/uploads/products',
        'public_url'  => '/assets/uploads/products',
    ],

    'paths' => [
        'root'    => $rootPath,
        'views'   => $rootPath . '/src/Views',
        'logs'    => $rootPath . '/storage/logs/app.log',
    ],
];
