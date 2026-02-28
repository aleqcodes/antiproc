<?php
declare(strict_types=1);

function db_connection(string $path): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

function run_migrations(PDO $db, string $directory): void
{
    $db->exec('CREATE TABLE IF NOT EXISTS migrations (filename TEXT PRIMARY KEY, applied_at TEXT NOT NULL)');

    $appliedRows = $db->query('SELECT filename FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
    $applied = [];
    foreach ($appliedRows as $row) {
        $applied[(string) $row] = true;
    }

    $files = glob($directory . '/*.sql');
    if (!is_array($files)) {
        return;
    }

    sort($files);
    foreach ($files as $file) {
        $name = basename($file);
        if (isset($applied[$name])) {
            continue;
        }

        $sql = file_get_contents($file);
        if ($sql === false) {
            throw new RuntimeException('Unable to read migration: ' . $name);
        }

        $db->beginTransaction();
        try {
            $db->exec($sql);
            $stmt = $db->prepare('INSERT INTO migrations (filename, applied_at) VALUES (:filename, :applied_at)');
            $stmt->execute([
                'filename' => $name,
                'applied_at' => now_sql(),
            ]);
            $db->commit();
        } catch (Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }
}

function ensure_demo_user(PDO $db): void
{
    $stmt = $db->prepare('SELECT id FROM users WHERE id = 1 LIMIT 1');
    $stmt->execute();
    if ($stmt->fetchColumn() !== false) {
        return;
    }

    $insert = $db->prepare('INSERT INTO users (id, name, created_at) VALUES (1, :name, :created_at)');
    $insert->execute([
        'name' => 'MVP User',
        'created_at' => now_sql(),
    ]);
}
