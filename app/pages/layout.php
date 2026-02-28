<?php
declare(strict_types=1);

$flash = flash_get();

$cssAssetPath = 'assets/css/app.css';
$cssVersion = time();
$cssFilePath = APP_ROOT . '/public/' . ltrim($cssAssetPath, '/');
if (is_file($cssFilePath)) {
    $version = filemtime($cssFilePath);
    if ($version !== false) {
        $cssVersion = $version;
    }
}

$themeScriptAssetPath = 'assets/js/theme.js';
$themeScriptVersion = time();
$themeScriptPath = APP_ROOT . '/public/' . ltrim($themeScriptAssetPath, '/');
if (is_file($themeScriptPath)) {
    $version = filemtime($themeScriptPath);
    if ($version !== false) {
        $themeScriptVersion = $version;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <script>
        (function () {
            var storageKey = 'focusos-theme';
            var savedTheme = null;

            try {
                savedTheme = localStorage.getItem(storageKey);
            } catch (error) {
                savedTheme = null;
            }

            var theme = savedTheme === 'dark' || savedTheme === 'light'
                ? savedTheme
                : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(asset_url($cssAssetPath)) ?>?v=<?= e((string) $cssVersion) ?>">
</head>
<body>
<nav class="navbar navbar-expand app-header">
    <div class="container app-header-inner">
        <a class="navbar-brand app-brand" href="<?= e(route_url('/dashboard')) ?>">
            <span class="app-brand-mark" aria-hidden="true">F</span>
            <span class="app-brand-text">FocusOS</span>
        </a>

        <div class="navbar-nav app-nav">
            <a class="nav-link <?= $activeRoute === '/dashboard' ? 'active' : '' ?>" href="<?= e(route_url('/dashboard')) ?>">Painel</a>
            <a class="nav-link <?= $activeRoute === '/tasks' ? 'active' : '' ?>" href="<?= e(route_url('/tasks')) ?>">Tarefas</a>
            <a class="nav-link <?= $activeRoute === '/focus' ? 'active' : '' ?>" href="<?= e(route_url('/focus')) ?>">Foco</a>
            <a class="nav-link <?= $activeRoute === '/progress' ? 'active' : '' ?>" href="<?= e(route_url('/progress')) ?>">Progresso</a>
        </div>

        <button type="button" class="btn app-theme-toggle" data-theme-toggle aria-pressed="false" title="Alternar tema">
            <span class="app-theme-toggle-dot" aria-hidden="true"></span>
            <span data-theme-toggle-label>Escuro</span>
        </button>
    </div>
</nav>

<?php if (is_array($flash)): ?>
    <div class="app-flash-layer" role="region" aria-label="Notificacoes">
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-0" role="alert">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    </div>
<?php endif; ?>

<main class="container py-4">
    <?= $content ?>
</main>

<footer class="app-footer mt-auto">
    <div class="container app-footer-inner">
        <div class="app-footer-brand">
            <span class="app-footer-mark" aria-hidden="true">F</span>
            <div>
                <strong>FocusOS</strong>
                <small>Sistema anti-procrastinacao</small>
            </div>
        </div>

        <p class="app-footer-text mb-0">&copy; <?= e((string) date('Y')) ?> FocusOS. Foco deliberado, progresso mensuravel.</p>

        <div class="app-footer-links">
            <a href="<?= e(route_url('/dashboard')) ?>">Painel</a>
            <a href="<?= e(route_url('/tasks')) ?>">Tarefas</a>
            <a href="<?= e(route_url('/focus')) ?>">Foco</a>
            <a href="<?= e(route_url('/progress')) ?>">Progresso</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script type="module" src="<?= e(asset_url($themeScriptAssetPath)) ?>?v=<?= e((string) $themeScriptVersion) ?>"></script>
<?php if (is_string($pageScript) && $pageScript !== ''): ?>
    <?php
    $scriptVersion = time();
    $scriptPath = APP_ROOT . '/public/' . ltrim($pageScript, '/');
    if (is_file($scriptPath)) {
        $version = filemtime($scriptPath);
        if ($version !== false) {
            $scriptVersion = $version;
        }
    }
    ?>
    <script type="module" src="<?= e(asset_url($pageScript)) ?>?v=<?= e((string) $scriptVersion) ?>"></script>
<?php endif; ?>
</body>
</html>
