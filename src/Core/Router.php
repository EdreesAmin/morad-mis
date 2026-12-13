<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes) {}

    public function dispatch(): void
    {
        // Allow a-z, A-Z, 0-9, underscore, hyphen — but nothing else (safe against path injection)
        $page   = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['page']   ?? 'dashboard');
        $action = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['action'] ?? 'index');
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $key    = "{$method}:{$action}";

        // Public pages
        $public = ['login', 'forgot'];
        if (!in_array($page, $public, true) && !Auth::check()) {
            if (ob_get_level() > 0) ob_end_clean();
            header('Location: index.php?page=login');
            exit;
        }

        if (!isset($this->routes[$page][$key])) {
            $this->renderError(404, "Route not found: {$page} / {$action}");
            return;
        }

        [$class, $methodName] = $this->routes[$page][$key];

        if (!class_exists($class)) {
            $this->renderError(500, "Controller class not found: {$class}");
            return;
        }

        $controller = new $class();

        if (!method_exists($controller, $methodName)) {
            $this->renderError(500, "Action not found: {$class}::{$methodName}()");
            return;
        }

        try {
            $controller->$methodName();
        } catch (\Throwable $e) {
            if (ob_get_level() > 0) ob_end_clean();

            Logger::error($e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->renderError(500, $e->getMessage(), $e);
        }
    }

    private function renderError(int $code, string $message, ?\Throwable $e = null): void
    {
        if (ob_get_level() > 0) ob_end_clean();

        http_response_code($code);
        header('Content-Type: text/html; charset=utf-8');

        $debug = ($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG')) !== 'false';
        $view  = BASE_PATH . '/views/errors/' . $code . '.php';

        if (is_file($view) && $debug === false) {
            require $view;
            return;
        }

        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Error ' . $code . '</title>';
        echo '<link rel="stylesheet" href="' . (defined('APP_URL') ? APP_URL : '') . '/public/assets/css/app.css"></head>';
        echo '<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">';
        echo '<div class="max-w-2xl w-full bg-white rounded-xl shadow p-6">';
        echo '<h1 class="text-xl font-bold text-red-600 mb-2">Error ' . $code . '</h1>';
        echo '<p class="text-sm text-slate-700 mb-4">' . htmlspecialchars($message) . '</p>';

        if ($debug && $e) {
            echo '<details class="text-xs bg-slate-50 p-3 rounded border">';
            echo '<summary class="cursor-pointer font-semibold">Stack trace</summary>';
            echo '<pre class="mt-2 overflow-x-auto">';
            echo htmlspecialchars($e->getFile() . ':' . $e->getLine() . "\n\n" . $e->getTraceAsString());
            echo '</pre></details>';
        }

        echo '<a href="index.php?page=login" class="inline-block mt-4 text-sm text-blue-600 hover:underline">← Back to login</a>';
        echo '</div></body></html>';
    }
}
