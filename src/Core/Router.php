<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal router: register(method, pattern, handler, middleware).
 * Patterns look like "/products/{id}". Handler is [ControllerClass, 'method']
 * or a Closure. Middleware entries are class names implementing handle(Request, callable $next).
 */
final class Router
{
    private array $routes = [];
    private string $groupPrefix = '';
    private array $groupMiddleware = [];

    public function get(string $pattern, array|\Closure $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array|\Closure $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    public function put(string $pattern, array|\Closure $handler, array $middleware = []): void
    {
        $this->add('PUT', $pattern, $handler, $middleware);
    }

    public function delete(string $pattern, array|\Closure $handler, array $middleware = []): void
    {
        $this->add('DELETE', $pattern, $handler, $middleware);
    }

    /**
     * Group a set of routes under a shared prefix + shared middleware.
     * Example: $router->group('/api', [AuthMiddleware::class], function ($r) { ... });
     */
    public function group(string $prefix, array $middleware, \Closure $callback): void
    {
        $previousPrefix = $this->groupPrefix;
        $previousMiddleware = $this->groupMiddleware;

        $this->groupPrefix .= $prefix;
        $this->groupMiddleware = array_merge($this->groupMiddleware, $middleware);

        $callback($this);

        $this->groupPrefix = $previousPrefix;
        $this->groupMiddleware = $previousMiddleware;
    }

    private function add(string $method, string $pattern, array|\Closure $handler, array $middleware): void
    {
        $fullPattern = $this->groupPrefix . $pattern;
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $fullPattern);

        $this->routes[] = [
            'method'     => $method,
            'regex'      => '#^' . $regex . '$#',
            'handler'    => $handler,
            'middleware' => array_merge($this->groupMiddleware, $middleware),
            'pattern'    => $fullPattern,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, fn ($key) => is_string($key), ARRAY_FILTER_USE_KEY);
            $request->setParams($params);

            $this->runWithMiddleware($route['middleware'], $request, function () use ($route, $request) {
                $this->invokeHandler($route['handler'], $request);
            });
            return;
        }
       
        $this->handleNotFound($request);
    }

    /**
     * @param array<int, string|array{0:string,1:array}> $middlewareEntries
     *   Either "AuthMiddleware::class" or ["RoleMiddleware::class", ['admin','manager']]
     */
    private function runWithMiddleware(array $middlewareEntries, Request $request, \Closure $finalHandler): void
    {
        $pipeline = array_reduce(
            array_reverse($middlewareEntries),
            function (\Closure $next, string|array $entry) {
                [$middlewareClass, $args] = is_array($entry) ? $entry : [$entry, []];
                return function (Request $request) use ($middlewareClass, $args, $next) {
                    /** @var object $middleware */
                    $middleware = new $middlewareClass(...$args);
                    $middleware->handle($request, $next);
                };
            },
            $finalHandler
        );

        $pipeline($request);
    }

    private function invokeHandler(array|\Closure $handler, Request $request): void
    {
        if ($handler instanceof \Closure) {
            $handler($request);
            return;
        }

        [$controllerClass, $methodName] = $handler;
        $controller = new $controllerClass();
        $controller->$methodName($request);
    }

    private function handleNotFound(Request $request): void
    {
        if ($request->isAjax()) {
            Response::notFound('Không tìm thấy đường dẫn API.');
        }
        http_response_code(404);
        echo Response404Page();
    }
}

if (!function_exists('Response404Page')) {
    function Response404Page(): string
    {
        return '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8">'
            . '<title>404 - Không tìm thấy</title>'
            . '<style>body{font-family:system-ui,sans-serif;background:#F7F8FA;color:#14171F;'
            . 'display:flex;align-items:center;justify-content:center;height:100vh;margin:0}'
            . '.box{text-align:center}h1{font-size:64px;margin:0;color:#1F4B43}'
            . 'a{color:#C2571B;text-decoration:none;font-weight:600}</style></head>'
            . '<body><div class="box"><h1>404</h1><p>Trang bạn tìm không tồn tại.</p>'
            . '<a href="/">&larr; Về trang chủ</a></div></body></html>';
    }
}
