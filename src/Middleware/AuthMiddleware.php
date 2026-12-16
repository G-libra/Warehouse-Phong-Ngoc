<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\JWT;
use App\Core\Request;
use App\Core\Response;
use App\Models\User;

final class AuthMiddleware
{
    public function handle(Request $request, callable $next): void
    {
        $config = Config::all();
        $cookieName = $config['auth']['cookie_name'];

        $token = $request->cookie($cookieName) ?? $request->bearerToken();
        $claims = $token ? JWT::verify($token) : null;

        if (!$claims) {
            $this->reject($request, 'Phiên đăng nhập đã hết hạn, vui lòng đăng nhập lại.');
            return;
        }

        // Re-fetch from DB (not just trust the token) so a disabled account is blocked immediately.
        $user = User::find((int) $claims['sub']);
        if (!$user || $user['status'] !== 'active') {
            $this->reject($request, 'Tài khoản không còn hoạt động.');
            return;
        }

        unset($user['password_hash']);
        Auth::setCurrentUser($user);
        $request->setUser($user);

        if ($this->isMutating($request) && !$this->csrfOk($request)) {
            $this->reject($request, 'Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang và thử lại.', 403);
            return;
        }

        $next($request);
    }

    private function isMutating(Request $request): bool
    {
        return in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'], true);
    }

    /** Accepts the token from either the X-CSRF-Token header (fetch/AJAX) or a _csrf form field (plain HTML forms). */
    private function csrfOk(Request $request): bool
    {
        $token = $request->header('X-CSRF-Token') ?? (string) $request->input('_csrf');
        return Csrf::verify($token);
    }

    private function reject(Request $request, string $message, int $status = 401): void
    {
        if ($request->isAjax()) {
            Response::json(null, $message, false, $status);
            return;
        }
        if ($status === 403) {
            http_response_code(403);
            echo '<h1 style="font-family:sans-serif;padding:40px">' . htmlspecialchars($message) . '</h1>';
            return;
        }
        Response::redirect('/login');
    }
}
