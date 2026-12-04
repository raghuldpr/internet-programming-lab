<?php
// Optional router for the PHP development server. Only public assets are served directly.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
} elseif (str_starts_with($path, '/assets/') && !str_contains($path, '..')
    && is_file(__DIR__ . $path) && !str_ends_with(strtolower($path), '.php')) {
    return false;
} else {
    http_response_code(404);
}
