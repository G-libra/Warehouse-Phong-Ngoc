<?php

declare(strict_types=1);

namespace App\Core;

/**
 * No template compiler — plain PHP files with htmlspecialchars() everywhere
 * output is user-controlled. render() buffers the page view, then buffers
 * the layout with $content injected, so every page shares one shell
 * (sidebar, topbar, flash messages, CSRF meta tag).
 */
final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $config = Config::all();
        $viewsPath = $config['paths']['views'];

        $data['currentUser'] = Auth::user();
        $data['csrfToken'] = Csrf::token();
        $data['flash'] = Session::pullFlash();

        $content = self::renderFile($viewsPath . '/' . $view . '.php', $data);

        if ($layout === null) {
            return $content;
        }

        $data['content'] = $content;
        return self::renderFile($viewsPath . '/' . $layout . '.php', $data);
    }

    private static function renderFile(string $path, array $data): string
    {
        if (!file_exists($path)) {
            throw new \RuntimeException("View not found: {$path}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }
}
