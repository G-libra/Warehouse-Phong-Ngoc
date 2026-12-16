<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Every JSON response follows the same envelope:
 *   { "success": true/false, "data": {...}, "message": "..." }
 */
final class Response
{
    public static function json(mixed $data = null, string $message = '', bool $success = true, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'data'    => $data,
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function ok(mixed $data = null, string $message = 'OK'): never
    {
        self::json($data, $message, true, 200);
    }

    public static function created(mixed $data = null, string $message = 'Đã tạo thành công'): never
    {
        self::json($data, $message, true, 201);
    }

    public static function fail(string $message = 'Có lỗi xảy ra', int $status = 400, mixed $data = null): never
    {
        self::json($data, $message, false, $status);
    }

    public static function unauthorized(string $message = 'Vui lòng đăng nhập'): never
    {
        self::json(null, $message, false, 401);
    }

    public static function forbidden(string $message = 'Bạn không có quyền thực hiện hành động này'): never
    {
        self::json(null, $message, false, 403);
    }

    public static function notFound(string $message = 'Không tìm thấy dữ liệu'): never
    {
        self::json(null, $message, false, 404);
    }

    public static function validationError(array $errors, string $message = 'Dữ liệu không hợp lệ'): never
    {
        self::json($errors, $message, false, 422);
    }

    public static function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    public static function view(string $view, array $data = [], ?string $layout = 'layouts/app'): never
    {
        echo View::render($view, $data, $layout);
        exit;
    }
}
