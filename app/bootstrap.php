<?php
declare(strict_types=1);

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = require APP_ROOT . '/app/config.php';
date_default_timezone_set((string) $config['timezone']);

require APP_ROOT . '/app/lib/db.php';
require APP_ROOT . '/app/lib/helpers.php';
require APP_ROOT . '/app/lib/security.php';
require APP_ROOT . '/app/lib/tasks.php';
require APP_ROOT . '/app/lib/focus.php';
require APP_ROOT . '/app/lib/gamification.php';
require APP_ROOT . '/app/lib/dashboard.php';

$db = db_connection((string) $config['db_path']);
run_migrations($db, APP_ROOT . '/database/migrations');
ensure_demo_user($db);

return [
    'db' => $db,
    'config' => $config,
    'user_id' => 1,
];
