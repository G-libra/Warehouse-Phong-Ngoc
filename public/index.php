<?php

declare(strict_types=1);

// ---------------------------------------------------------------------
// Front controller. Every request (page or /api/*) is rewritten here by
// .htaccess, then routed by src/routes.php through App\Core\Router.
// ---------------------------------------------------------------------

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Config;
use App\Core\Logger;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

$config = Config::all();

if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

set_exception_handler(function (\Throwable $e) use ($config) {
    Logger::exception($e);
    http_response_code(500);
    if ($config['app']['debug']) {
        echo '<pre style="padding:24px;background:#1F1B16;color:#F5F1E8;font:14px/1.5 monospace">';
        echo htmlspecialchars($e->getMessage() . "\n\n" . $e->getTraceAsString());
        echo '</pre>';
    } else {
        echo '<h1 style="font-family:sans-serif">Đã có lỗi xảy ra. Vui lòng thử lại sau.</h1>';
    }
});

try {
    $request = new Request();
    $router = new Router();
    require dirname(__DIR__) . '/src/routes.php';
    $router->dispatch($request);
} catch (\Throwable $e) {
    Logger::exception($e);
    http_response_code(500);
    if ($config['app']['debug']) {
        throw $e;
    }
    if ($request->isAjax()) {
        Response::fail('Đã có lỗi xảy ra ở máy chủ.', 500);
    }
    echo '<h1 style="font-family:sans-serif">Đã có lỗi xảy ra. Vui lòng thử lại sau.</h1>';
}
