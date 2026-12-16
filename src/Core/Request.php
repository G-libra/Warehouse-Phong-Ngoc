<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Wraps the raw superglobals so controllers never touch $_GET/$_POST directly.
 * Also carries route params and the authenticated user once middleware runs.
 */
final class Request
{
    private array $query;
    private array $body;
    private array $files;
    private array $params = [];
    private ?array $user = null;

    public function __construct()
    {
        $this->query = $_GET ?? [];
        $this->files = $_FILES ?? [];
        $this->body = $this->parseBody();
    }

    private function parseBody(): array
    {
        $actualMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        // JSON body
        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input') ?: '';
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        // POST thật, bao gồm multipart/form-data.
        // Có thể có _method=PUT/DELETE để method override,
        // nhưng dữ liệu vẫn nằm trong $_POST.
        if ($actualMethod === 'POST') {
            return $_POST ?? [];
        }

        // PUT/PATCH/DELETE thật với application/x-www-form-urlencoded
        if (in_array($actualMethod, ['PUT', 'DELETE', 'PATCH'], true)) {
            $raw = file_get_contents('php://input') ?: '';
            parse_str($raw, $parsed);

            return is_array($parsed) ? $parsed : [];
        }

        return [];
    }

    public function method(): string
    {
        // Allow HTML forms to fake PUT/DELETE via a hidden _method field
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'POST' && !empty($_POST['_method'])) {
            return strtoupper((string) $_POST['_method']);
        }
        return $method;
    }

    public function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        // Strip a trailing slash (except root) for consistent route matching
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }
        return $path;
    }

    public function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_starts_with($this->path(), '/api/');
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function only(array $keys): array
    {
        return array_intersect_key_recursive($this->all(), $keys);
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    public function header(string $name): ?string
    {
        $key = 'HTTP_' . str_replace('-', '_', strtoupper($name));
        return $_SERVER[$key] ?? null;
    }

    public function cookie(string $name): ?string
    {
        return $_COOKIE[$name] ?? null;
    }

    public function bearerToken(): ?string
    {
        $header = $this->header('Authorization') ?? '';
        if (str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }
        return null;
    }

    // ---- route params, set by Router after matching ----
    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    // ---- authenticated user, set by AuthMiddleware ----
    public function setUser(?array $user): void
    {
        $this->user = $user;
    }

    public function user(): ?array
    {
        return $this->user;
    }

    public function isAuthenticated(): bool
    {
        return $this->user !== null;
    }
}

if (!function_exists('array_intersect_key_recursive')) {
    function array_intersect_key_recursive(array $array, array $keys): array
    {
        return array_intersect_key($array, array_flip($keys));
    }
}
