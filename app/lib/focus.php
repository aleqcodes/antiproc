<?php
declare(strict_types=1);

function focus_active_session(PDO $db, int $userId): ?array
{
    $sql = <<<'SQL'
        SELECT
            fs.*,
            t.title AS task_title,
            s.title AS step_title
        FROM focus_sessions fs
        INNER JOIN tasks t ON t.id = fs.task_id
        INNER JOIN task_steps s ON s.id = fs.step_id
        WHERE fs.user_id = :user_id
          AND fs.end_at IS NULL
        ORDER BY fs.id DESC
        LIMIT 1
    SQL;

    $stmt = $db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function focus_start_session(PDO $db, int $userId, int $taskId, int $stepId, int $plannedMinutes): int
{
    $stmt = $db->prepare(
        'INSERT INTO focus_sessions
         (user_id, task_id, step_id, start_at, end_at, planned_minutes, duration_minutes, completed, fail_reason, created_at)
         VALUES
         (:user_id, :task_id, :step_id, :start_at, NULL, :planned_minutes, 0, 0, NULL, :created_at)'
    );
    $stmt->execute([
        'user_id' => $userId,
        'task_id' => $taskId,
        'step_id' => $stepId,
        'start_at' => now_sql(),
        'planned_minutes' => max(1, $plannedMinutes),
        'created_at' => now_sql(),
    ]);

    return (int) $db->lastInsertId();
}

function focus_find_open_session(PDO $db, int $userId, int $sessionId): ?array
{
    $stmt = $db->prepare(
        'SELECT * FROM focus_sessions
         WHERE id = :id
           AND user_id = :user_id
           AND end_at IS NULL
         LIMIT 1'
    );
    $stmt->execute([
        'id' => $sessionId,
        'user_id' => $userId,
    ]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function focus_close_session(PDO $db, int $sessionId, bool $completed, ?string $failReason, int $durationMinutes): void
{
    $stmt = $db->prepare(
        'UPDATE focus_sessions
         SET end_at = :end_at,
             completed = :completed,
             fail_reason = :fail_reason,
             duration_minutes = :duration_minutes
         WHERE id = :id'
    );
    $stmt->execute([
        'id' => $sessionId,
        'end_at' => now_sql(),
        'completed' => $completed ? 1 : 0,
        'fail_reason' => $failReason,
        'duration_minutes' => max(0, $durationMinutes),
    ]);
}

function focus_minutes_since(string $startAt): int
{
    $ts = strtotime($startAt);
    if ($ts === false) {
        return 0;
    }

    return (int) floor(max(0, time() - $ts) / 60);
}

function focus_fails_today(PDO $db, int $userId): int
{
    $stmt = $db->prepare(
        "SELECT COUNT(*)
         FROM focus_sessions
         WHERE user_id = :user_id
           AND completed = 0
           AND end_at IS NOT NULL
           AND date(start_at) = date('now', 'localtime')"
    );
    $stmt->execute(['user_id' => $userId]);
    return (int) $stmt->fetchColumn();
}
