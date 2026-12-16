<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

/**
 * Usage in routes.php:  [RoleMiddleware::class, [['admin','manager']]]
 * Must run AFTER AuthMiddleware in the same route's middleware list.
 */
final class RoleMiddleware
{
    private array $allowedRoles;

    public function __construct(array $allowedRoles)
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function handle(Request $request, callable $next): void
    {
        if (!Auth::hasRole($this->allowedRoles)) {
            $message = 'Bạn không có quyền truy cập chức năng này.';
            if ($request->isAjax()) {
                Response::forbidden($message);
                return;
            }
            http_response_code(403);
            echo $this->forbiddenPage($message);
            return;
        }

        $next($request);
    }

    private function forbiddenPage(string $message): string
    {
        $safe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        return '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8">'
            . '<title>403 - Không có quyền</title>'
            . '<style>body{font-family:system-ui,sans-serif;background:#F7F8FA;color:#14171F;'
            . 'display:flex;align-items:center;justify-content:center;height:100vh;margin:0}'
            . '.box{text-align:center}h1{font-size:64px;margin:0;color:#C23B22}'
            . 'a{color:#C2571B;text-decoration:none;font-weight:600}</style></head>'
            . "<body><div class=\"box\"><h1>403</h1><p>{$safe}</p>"
            . '<a href="/">&larr; Về trang chủ</a></div></body></html>';
    }
}
