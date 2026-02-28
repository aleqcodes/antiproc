<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

require APP_ROOT . '/app/lib/helpers.php';
require APP_ROOT . '/app/lib/db.php';

$config = require APP_ROOT . '/app/config.php';

$db = db_connection((string) $config['db_path']);
run_migrations($db, APP_ROOT . '/database/migrations');
ensure_demo_user($db);

echo "Migrations done." . PHP_EOL;
