<?php
declare(strict_types=1);

function tasks_list(PDO $db, int $userId): array
{
    $sql = <<<'SQL'
        SELECT
            t.*,
            (
                SELECT s.title
                FROM task_steps s
                WHERE s.task_id = t.id AND s.done_at IS NULL
                ORDER BY s.position ASC, s.id ASC
                LIMIT 1
            ) AS next_step,
            (
                SELECT COUNT(*)
                FROM task_steps s2
                WHERE s2.task_id = t.id AND s2.done_at IS NULL
            ) AS pending_steps
        FROM tasks t
        WHERE t.user_id = :user_id
        ORDER BY
            CASE t.status
                WHEN 'active' THEN 0
                WHEN 'backlog' THEN 1
                ELSE 2
            END,
            t.priority ASC,
            t.est_minutes ASC,
            t.created_at ASC
    SQL;

    $stmt = $db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}

function task_create(PDO $db, int $userId, string $title, int $priority, int $estMinutes, string $energy): int
{
    $cleanTitle = trim($title);
    if ($cleanTitle === '') {
        throw new InvalidArgumentException('O titulo da tarefa e obrigatorio.');
    }

    $priority = max(1, min(5, $priority));
    $estMinutes = max(1, $estMinutes);

    $energy = strtolower(trim($energy));
    if (!in_array($energy, ['low', 'medium', 'high'], true)) {
        $energy = 'medium';
    }

    $stmt = $db->prepare(
        'INSERT INTO tasks (user_id, title, priority, est_minutes, energy, status, created_at)
         VALUES (:user_id, :title, :priority, :est_minutes, :energy, :status, :created_at)'
    );
    $stmt->execute([
        'user_id' => $userId,
        'title' => $cleanTitle,
        'priority' => $priority,
        'est_minutes' => $estMinutes,
        'energy' => $energy,
        'status' => 'backlog',
        'created_at' => now_sql(),
    ]);

    return (int) $db->lastInsertId();
}

function task_find(PDO $db, int $userId, int $taskId): ?array
{
    $stmt = $db->prepare('SELECT * FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmt->execute([
        'id' => $taskId,
        'user_id' => $userId,
    ]);

    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function task_set_status(PDO $db, int $userId, int $taskId, string $status): void
{
    if (!in_array($status, ['backlog', 'active', 'done'], true)) {
        throw new InvalidArgumentException('Status da tarefa invalido.');
    }

    if ($status === 'active') {
        $reset = $db->prepare("UPDATE tasks SET status = 'backlog' WHERE user_id = :user_id AND status = 'active' AND id <> :id");
        $reset->execute([
            'user_id' => $userId,
            'id' => $taskId,
        ]);
    }

    $stmt = $db->prepare('UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id');
    $stmt->execute([
        'status' => $status,
        'id' => $taskId,
        'user_id' => $userId,
    ]);
}

function task_steps(PDO $db, int $taskId): array
{
    $stmt = $db->prepare('SELECT * FROM task_steps WHERE task_id = :task_id ORDER BY position ASC, id ASC');
    $stmt->execute(['task_id' => $taskId]);
    return $stmt->fetchAll();
}

function task_add_step(PDO $db, int $taskId, string $title): int
{
    $cleanTitle = trim($title);
    if ($cleanTitle === '') {
        throw new InvalidArgumentException('O titulo do passo e obrigatorio.');
    }

    $positionStmt = $db->prepare('SELECT COALESCE(MAX(position), 0) + 1 FROM task_steps WHERE task_id = :task_id');
    $positionStmt->execute(['task_id' => $taskId]);
    $position = (int) $positionStmt->fetchColumn();

    $stmt = $db->prepare(
        'INSERT INTO task_steps (task_id, title, position, done_at, created_at)
         VALUES (:task_id, :title, :position, NULL, :created_at)'
    );
    $stmt->execute([
        'task_id' => $taskId,
        'title' => $cleanTitle,
        'position' => $position,
        'created_at' => now_sql(),
    ]);

    return (int) $db->lastInsertId();
}

function task_next_pending_step(PDO $db, int $taskId): ?array
{
    $stmt = $db->prepare(
        'SELECT * FROM task_steps
         WHERE task_id = :task_id AND done_at IS NULL
         ORDER BY position ASC, id ASC
         LIMIT 1'
    );
    $stmt->execute(['task_id' => $taskId]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

function task_mark_step_done(PDO $db, int $stepId): void
{
    $stmt = $db->prepare('UPDATE task_steps SET done_at = :done_at WHERE id = :id');
    $stmt->execute([
        'done_at' => now_sql(),
        'id' => $stepId,
    ]);
}

function task_has_pending_steps(PDO $db, int $taskId): bool
{
    $stmt = $db->prepare('SELECT COUNT(*) FROM task_steps WHERE task_id = :task_id AND done_at IS NULL');
    $stmt->execute(['task_id' => $taskId]);
    return (int) $stmt->fetchColumn() > 0;
}

function task_pick_next(PDO $db, int $userId): ?array
{
    $sql = <<<'SQL'
        SELECT *
        FROM tasks
        WHERE user_id = :user_id
          AND status IN ('active', 'backlog')
        ORDER BY priority ASC, est_minutes ASC, created_at ASC
        LIMIT 1
    SQL;

    $stmt = $db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

function task_pick_with_step(PDO $db, int $userId): ?array
{
    $task = task_pick_next($db, $userId);
    if ($task === null) {
        return null;
    }

    $step = task_next_pending_step($db, (int) $task['id']);
    if ($step === null) {
        task_add_step($db, (int) $task['id'], 'Abra o projeto e faca a menor acao possivel.');
        $step = task_next_pending_step($db, (int) $task['id']);
    }

    if ($step === null) {
        return null;
    }

    return [
        'task' => $task,
        'step' => $step,
    ];
}
