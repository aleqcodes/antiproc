<?php
declare(strict_types=1);

$flash = flash_get();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg border-bottom bg-light-subtle">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= e(route_url('/dashboard')) ?>">FocusOS</a>
        <div class="navbar-nav">
            <a class="nav-link <?= $activeRoute === '/dashboard' ? 'active' : '' ?>" href="<?= e(route_url('/dashboard')) ?>">Painel</a>
            <a class="nav-link <?= $activeRoute === '/tasks' ? 'active' : '' ?>" href="<?= e(route_url('/tasks')) ?>">Tarefas</a>
            <a class="nav-link <?= $activeRoute === '/focus' ? 'active' : '' ?>" href="<?= e(route_url('/focus')) ?>">Foco</a>
            <a class="nav-link <?= $activeRoute === '/progress' ? 'active' : '' ?>" href="<?= e(route_url('/progress')) ?>">Progresso</a>
        </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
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
    <script type="module" src="<?= e($pageScript) ?>?v=<?= e((string) $scriptVersion) ?>"></script>
<?php endif; ?>
</body>
</html>
