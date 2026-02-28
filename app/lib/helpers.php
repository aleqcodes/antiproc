<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function now_sql(): string
{
    return date('Y-m-d H:i:s');
}

function normalize_route(string $raw): string
{
    $route = '/' . trim($raw, '/');
    return $route === '/' ? '/dashboard' : $route;
}

function route_url(string $route, array $params = []): string
{
    $query = http_build_query(array_merge(['r' => normalize_route($route)], $params));
    return 'index.php?' . $query;
}

function asset_url(string $assetPath): string
{
    $asset = ltrim($assetPath, '/');
    $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $baseDir = str_replace('\\', '/', dirname($script));

    if ($baseDir === '/' || $baseDir === '.') {
        $baseDir = '';
    }

    return $baseDir . '/' . $asset;
}

function redirect_to(string $route, array $params = []): never
{
    header('Location: ' . route_url($route, $params));
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        return null;
    }

    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return $flash;
}

function render_page(string $viewFile, array $data = []): void
{
    $title = (string) ($data['title'] ?? 'FocusOS');
    $pageScript = $data['pageScript'] ?? null;
    $activeRoute = (string) ($data['activeRoute'] ?? '/dashboard');

    unset($data['title'], $data['pageScript'], $data['activeRoute']);

    extract($data, EXTR_SKIP);

    $viewPath = APP_ROOT . '/app/pages/' . ltrim($viewFile, '/');
    if (!is_file($viewPath)) {
        throw new RuntimeException('View not found: ' . $viewFile);
    }

    ob_start();
    require $viewPath;
    $content = (string) ob_get_clean();

    require APP_ROOT . '/app/pages/layout.php';
}
