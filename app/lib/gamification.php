<?php
declare(strict_types=1);

function xp_add(PDO $db, int $userId, int $amount, string $reason): void
{
    $stmt = $db->prepare(
        'INSERT INTO xp_log (user_id, amount, reason, created_at)
         VALUES (:user_id, :amount, :reason, :created_at)'
    );
    $stmt->execute([
        'user_id' => $userId,
        'amount' => $amount,
        'reason' => $reason,
        'created_at' => now_sql(),
    ]);
}

function xp_total(PDO $db, int $userId): int
{
    $stmt = $db->prepare('SELECT COALESCE(SUM(amount), 0) FROM xp_log WHERE user_id = :user_id');
    $stmt->execute(['user_id' => $userId]);
    return (int) $stmt->fetchColumn();
}

function xp_today(PDO $db, int $userId): int
{
    $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM xp_log WHERE user_id = :user_id AND date(created_at) = date('now', 'localtime')");
    $stmt->execute(['user_id' => $userId]);
    return (int) $stmt->fetchColumn();
}

function xp_recent(PDO $db, int $userId, int $limit = 15): array
{
    $stmt = $db->prepare('SELECT amount, reason, created_at FROM xp_log WHERE user_id = :user_id ORDER BY id DESC LIMIT :limit');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function level_from_xp(int $xp): array
{
    $thresholds = [1 => 0, 2 => 100, 3 => 250, 4 => 500, 5 => 800, 6 => 1200];
    $level = 1;
    $nextXp = null;

    foreach ($thresholds as $candidateLevel => $requiredXp) {
        if ($xp >= $requiredXp) {
            $level = $candidateLevel;
            continue;
        }

        $nextXp = $requiredXp;
        break;
    }

    return [
        'level' => $level,
        'next_xp' => $nextXp,
    ];
}

function streak_get(PDO $db, int $userId): ?array
{
    $stmt = $db->prepare('SELECT * FROM streaks WHERE user_id = :user_id LIMIT 1');
    $stmt->execute(['user_id' => $userId]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function streak_save(PDO $db, int $userId, int $current, int $best, ?string $lastSuccessDate): void
{
    $stmt = $db->prepare(
        'INSERT INTO streaks (user_id, current_streak, best_streak, last_success_date)
         VALUES (:user_id, :current_streak, :best_streak, :last_success_date)
         ON CONFLICT(user_id) DO UPDATE SET
            current_streak = excluded.current_streak,
            best_streak = excluded.best_streak,
            last_success_date = excluded.last_success_date'
    );
    $stmt->execute([
        'user_id' => $userId,
        'current_streak' => $current,
        'best_streak' => $best,
        'last_success_date' => $lastSuccessDate,
    ]);
}

function streak_touch_success(PDO $db, int $userId): int
{
    $today = date('Y-m-d');
    $row = streak_get($db, $userId);

    if ($row === null) {
        streak_save($db, $userId, 1, 1, $today);
        return 1;
    }

    $current = (int) $row['current_streak'];
    $best = (int) $row['best_streak'];
    $last = (string) ($row['last_success_date'] ?? '');

    if ($last === $today) {
        return $current;
    }

    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $newCurrent = $last === $yesterday ? $current + 1 : 1;
    $newBest = max($best, $newCurrent);

    streak_save($db, $userId, $newCurrent, $newBest, $today);
    return $newCurrent;
}

function streak_reset_current(PDO $db, int $userId): void
{
    $row = streak_get($db, $userId);
    if ($row === null) {
        streak_save($db, $userId, 0, 0, null);
        return;
    }

    $lastSuccessDate = $row['last_success_date'] ?? null;
    streak_save($db, $userId, 0, (int) $row['best_streak'], is_string($lastSuccessDate) ? $lastSuccessDate : null);
}

function cooldown_until(PDO $db, int $userId): ?string
{
    $stmt = $db->prepare('SELECT cooldown_until FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $userId]);
    $value = $stmt->fetchColumn();

    if (!is_string($value) || $value === '') {
        return null;
    }

    $ts = strtotime($value);
    if ($ts === false || $ts <= time()) {
        cooldown_set($db, $userId, null);
        return null;
    }

    return $value;
}

function cooldown_set(PDO $db, int $userId, ?string $until): void
{
    $stmt = $db->prepare('UPDATE users SET cooldown_until = :cooldown_until WHERE id = :id');
    $stmt->execute([
        'id' => $userId,
        'cooldown_until' => $until,
    ]);
}

function gamification_on_session_completed(PDO $db, int $userId): void
{
    $streak = streak_touch_success($db, $userId);
    $bonus = min(10, $streak * 2);
    xp_add($db, $userId, 10 + $bonus, 'session_completed');
    cooldown_set($db, $userId, null);
}

function gamification_on_session_failed(PDO $db, int $userId, int $durationMinutes, int $cooldownMinutes): void
{
    $penalty = $durationMinutes < 10 ? -8 : -4;
    xp_add($db, $userId, $penalty, 'session_failed');
    streak_reset_current($db, $userId);

    $failsToday = focus_fails_today($db, $userId);
    if ($failsToday >= 3) {
        $until = date('Y-m-d H:i:s', time() + ($cooldownMinutes * 60));
        cooldown_set($db, $userId, $until);
    }
}

function gamification_snapshot(PDO $db, int $userId): array
{
    $totalXp = xp_total($db, $userId);
    $levelInfo = level_from_xp($totalXp);
    $streak = streak_get($db, $userId);

    return [
        'total_xp' => $totalXp,
        'today_xp' => xp_today($db, $userId),
        'level' => (int) $levelInfo['level'],
        'next_xp' => $levelInfo['next_xp'],
        'current_streak' => (int) ($streak['current_streak'] ?? 0),
        'best_streak' => (int) ($streak['best_streak'] ?? 0),
        'cooldown_until' => cooldown_until($db, $userId),
        'recent_xp' => xp_recent($db, $userId),
    ];
}
