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
             duration_minutes = :duration_minutes,
             paused_at = NULL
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

function focus_session_is_paused(array $session): bool
{
    $pausedAt = $session['paused_at'] ?? null;
    return is_string($pausedAt) && $pausedAt !== '';
}

function focus_current_pause_seconds(array $session, ?int $nowTs = null): int
{
    if (!focus_session_is_paused($session)) {
        return 0;
    }

    $pausedAtTs = strtotime((string) $session['paused_at']);
    if ($pausedAtTs === false) {
        return 0;
    }

    $nowTs ??= time();
    return max(0, $nowTs - $pausedAtTs);
}

function focus_elapsed_seconds(array $session, ?int $nowTs = null): int
{
    $startTs = strtotime((string) ($session['start_at'] ?? ''));
    if ($startTs === false) {
        return 0;
    }

    $nowTs ??= time();
    $pausedAccumulated = max(0, (int) ($session['paused_total_seconds'] ?? 0));

    if (focus_session_is_paused($session)) {
        $pausedAtTs = strtotime((string) $session['paused_at']);
        if ($pausedAtTs !== false) {
            $nowTs = $pausedAtTs;
        }
    }

    return max(0, ($nowTs - $startTs) - $pausedAccumulated);
}

function focus_elapsed_minutes_from_session(array $session): int
{
    return (int) floor(focus_elapsed_seconds($session) / 60);
}

function focus_pause_session(PDO $db, int $sessionId): void
{
    $stmt = $db->prepare(
        'UPDATE focus_sessions
         SET paused_at = :paused_at
         WHERE id = :id
           AND end_at IS NULL
           AND paused_at IS NULL'
    );

    $stmt->execute([
        'id' => $sessionId,
        'paused_at' => now_sql(),
    ]);

    if ($stmt->rowCount() < 1) {
        throw new RuntimeException('Nao foi possivel pausar esta sessao.');
    }
}

function focus_resume_session(PDO $db, array $session): void
{
    if (!focus_session_is_paused($session)) {
        throw new RuntimeException('Esta sessao nao esta pausada.');
    }

    $pausedAtTs = strtotime((string) $session['paused_at']);
    $pauseDelta = $pausedAtTs === false ? 0 : max(0, time() - $pausedAtTs);
    $newPausedTotal = max(0, (int) ($session['paused_total_seconds'] ?? 0)) + $pauseDelta;

    $stmt = $db->prepare(
        'UPDATE focus_sessions
         SET paused_at = NULL,
             paused_total_seconds = :paused_total_seconds
         WHERE id = :id
           AND end_at IS NULL'
    );
    $stmt->execute([
        'id' => (int) $session['id'],
        'paused_total_seconds' => $newPausedTotal,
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

function focus_task_stats(PDO $db, int $userId, int $taskId, int $sessionMinutes, int $currentSessionSeconds = 0, int $currentPausedSeconds = 0): ?array
{
    $taskStmt = $db->prepare('SELECT id, title, est_minutes FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1');
    $taskStmt->execute([
        'id' => $taskId,
        'user_id' => $userId,
    ]);
    $task = $taskStmt->fetch();
    if ($task === false) {
        return null;
    }

    $statsStmt = $db->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN end_at IS NOT NULL THEN duration_minutes ELSE 0 END), 0) AS tracked_minutes_closed,
            COALESCE(SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END), 0) AS completed_sessions,
            COALESCE(SUM(paused_total_seconds), 0) AS paused_seconds_total
         FROM focus_sessions
         WHERE user_id = :user_id
           AND task_id = :task_id"
    );
    $statsStmt->execute([
        'user_id' => $userId,
        'task_id' => $taskId,
    ]);
    $stats = $statsStmt->fetch();

    $estMinutes = max(1, (int) $task['est_minutes']);
    $sessionMinutes = max(1, $sessionMinutes);
    $suggestedSessions = (int) ceil($estMinutes / $sessionMinutes);

    $trackedClosed = (int) ($stats['tracked_minutes_closed'] ?? 0);
    $trackedCurrent = max(0, (int) floor($currentSessionSeconds / 60));
    $trackedTotal = $trackedClosed + $trackedCurrent;

    $pausedClosedSeconds = max(0, (int) ($stats['paused_seconds_total'] ?? 0));
    $pausedCurrentSeconds = max(0, $currentPausedSeconds);
    $pausedTotalMinutes = (int) floor(($pausedClosedSeconds + $pausedCurrentSeconds) / 60);

    return [
        'task_id' => (int) $task['id'],
        'task_title' => (string) $task['title'],
        'est_minutes' => $estMinutes,
        'suggested_sessions' => max(1, $suggestedSessions),
        'completed_sessions' => (int) ($stats['completed_sessions'] ?? 0),
        'tracked_minutes' => $trackedTotal,
        'paused_minutes' => $pausedTotalMinutes,
        'tracked_progress_percent' => max(0, min(100, (int) round(($trackedTotal / $estMinutes) * 100))),
    ];
}
