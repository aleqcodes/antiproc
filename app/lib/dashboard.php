<?php
declare(strict_types=1);

function dashboard_today(PDO $db, int $userId): array
{
    $stmt = $db->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END), 0) AS completed_sessions,
            COALESCE(SUM(CASE WHEN completed = 0 AND end_at IS NOT NULL THEN 1 ELSE 0 END), 0) AS failed_sessions,
            COALESCE(SUM(CASE WHEN completed = 1 THEN duration_minutes ELSE 0 END), 0) AS focused_minutes
         FROM focus_sessions
         WHERE user_id = :user_id
           AND date(start_at) = date('now', 'localtime')"
    );
    $stmt->execute(['user_id' => $userId]);
    $row = $stmt->fetch();

    if ($row === false) {
        return [
            'completed_sessions' => 0,
            'failed_sessions' => 0,
            'focused_minutes' => 0,
            'abandonment_rate' => 0,
            'xp_today' => xp_today($db, $userId),
        ];
    }

    $completed = (int) $row['completed_sessions'];
    $failed = (int) $row['failed_sessions'];
    $total = $completed + $failed;

    return [
        'completed_sessions' => $completed,
        'failed_sessions' => $failed,
        'focused_minutes' => (int) $row['focused_minutes'],
        'abandonment_rate' => $total === 0 ? 0 : round(($failed / $total) * 100, 1),
        'xp_today' => xp_today($db, $userId),
    ];
}

function dashboard_week(PDO $db, int $userId): array
{
    $stmt = $db->prepare(
        "SELECT
            date(start_at) AS day,
            COALESCE(SUM(CASE WHEN completed = 1 THEN duration_minutes ELSE 0 END), 0) AS focused_minutes,
            COALESCE(SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END), 0) AS completed_sessions
         FROM focus_sessions
         WHERE user_id = :user_id
           AND date(start_at) >= date('now', '-6 days', 'localtime')
         GROUP BY date(start_at)
         ORDER BY day ASC"
    );
    $stmt->execute(['user_id' => $userId]);
    $rows = $stmt->fetchAll();

    $byDay = [];
    foreach ($rows as $row) {
        $byDay[(string) $row['day']] = $row;
    }

    $result = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime('-' . $i . ' days'));
        $result[] = [
            'day' => $day,
            'completed_sessions' => (int) ($byDay[$day]['completed_sessions'] ?? 0),
            'focused_minutes' => (int) ($byDay[$day]['focused_minutes'] ?? 0),
        ];
    }

    return $result;
}
