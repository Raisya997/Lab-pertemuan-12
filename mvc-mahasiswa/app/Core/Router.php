<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            $path = '/';
        }
        $this->routes[strtoupper($method)][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        // Hilangkan direktori aplikasi dari URL, misalnya /mvc-mahasiswa/public.
        if ($base !== '' && $base !== '.' && str_starts_with($path, $base . '/')) {
            $path = substr($path, strlen($base));
        }

        // Dukung kedua bentuk URL:
        // /mvc-mahasiswa/public/index.php/mahasiswa
        // /mvc-mahasiswa/public/mahasiswa (dengan mod_rewrite aktif)
        if ($path === '/index.php') {
            $path = '/';
        } elseif (str_starts_with($path, '/index.php/')) {
            $path = substr($path, strlen('/index.php'));
        }

        $path = '/' . trim($path, '/');
        if ($path === '/') {
            $path = '/';
        }

        $method = strtoupper($method);
        $handler = $this->routes[$method][$path] ?? null;
        if ($handler === null) {
            http_response_code(404);
            echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>404</title><body><h1>404 - Halaman tidak ditemukan</h1><p>Route: ' . htmlspecialchars($method . ' ' . $path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p><p><a href="' . htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') . '">Kembali ke beranda</a></p></body></html>';
            return;
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            (new $class())->$action();
            return;
        }
        $handler();
    }
}
