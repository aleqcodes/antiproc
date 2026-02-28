<?php
declare(strict_types=1);

$reasonMeta = [
    'session_completed' => ['label' => 'Sessao de foco concluida', 'icon' => 'O', 'tone' => 'success'],
    'session_failed' => ['label' => 'Sessao abandonada', 'icon' => 'x', 'tone' => 'danger'],
];

$levelThresholds = [
    1 => 0,
    2 => 100,
    3 => 250,
    4 => 500,
    5 => 800,
    6 => 1200,
];

$level = (int) ($progress['level'] ?? 1);
$totalXp = (int) ($progress['total_xp'] ?? 0);
$todayXp = (int) ($progress['today_xp'] ?? 0);
$currentStreak = (int) ($progress['current_streak'] ?? 0);
$bestStreak = (int) ($progress['best_streak'] ?? 0);
$nextXp = isset($progress['next_xp']) && $progress['next_xp'] !== null ? (int) $progress['next_xp'] : null;

$floorXp = (int) ($levelThresholds[$level] ?? 0);
$remainingXp = $nextXp === null ? 0 : max(0, $nextXp - $totalXp);

if ($nextXp === null) {
    $progressPercent = 100;
} else {
    $span = max(1, $nextXp - $floorXp);
    $value = (int) round((($totalXp - $floorXp) / $span) * 100);
    $progressPercent = max(0, min(100, $value));
}

$fmtNumber = static function (int $value): string {
    return number_format($value, 0, ',', '.');
};

$formatDate = static function (string $raw): string {
    $timestamp = strtotime($raw);
    if ($timestamp === false) {
        return $raw;
    }

    $day = date('Y-m-d', $timestamp);
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $hour = date('H:i', $timestamp);

    if ($day === $today) {
        return 'Hoje, ' . $hour;
    }

    if ($day === $yesterday) {
        return 'Ontem, ' . $hour;
    }

    $months = [
        '01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr',
        '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
        '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez',
    ];

    $month = $months[date('m', $timestamp)] ?? date('m', $timestamp);
    return date('d', $timestamp) . ' ' . $month . ', ' . $hour;
};
?>

<style>
    body {
        background: #f3f5f9;
    }

    .navbar {
        background: #ffffff !important;
    }

    .navbar .navbar-brand {
        color: #0f172a;
        font-size: 1.85rem;
        font-weight: 700;
    }

    .navbar .navbar-nav {
        margin-left: auto;
    }

    .navbar .nav-link {
        color: #64748b;
        border-bottom: 3px solid transparent;
        padding: 1rem 0.8rem;
        margin-left: 0.35rem;
    }

    .navbar .nav-link.active {
        color: #ea580c;
        border-bottom-color: #ea580c;
    }

    .progress-page {
        margin-top: 0.2rem;
    }

    .progress-title {
        font-size: clamp(2.2rem, 4vw, 3.3rem);
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin-bottom: 0.35rem;
    }

    .progress-subtitle {
        color: #5b6f90;
        font-size: 1.12rem;
        margin-bottom: 0;
    }

    .progress-stat-card,
    .progress-level-card,
    .progress-history-card {
        border: 1px solid #d9e2ef;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .progress-stat-card .card-body {
        padding: 1.25rem 1.35rem;
    }

    .stat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #506485;
        font-size: 1.05rem;
        margin-bottom: 0.55rem;
    }

    .stat-icon {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        display: inline-grid;
        place-items: center;
        background: #fff0e7;
        color: #ea580c;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .stat-value {
        font-size: clamp(2rem, 3vw, 3rem);
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.01em;
        margin-bottom: 0.35rem;
    }

    .stat-sub {
        color: #8a9ab2;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .stat-sub.success {
        color: #11a969;
        font-weight: 600;
    }

    .stat-sub.danger {
        color: #ef4444;
        font-weight: 600;
    }

    .progress-level-card .card-body {
        padding: 1.45rem 1.5rem 1.25rem;
    }

    .level-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .level-title {
        font-size: clamp(1.7rem, 2.4vw, 2.3rem);
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.3rem;
    }

    .level-subtitle {
        color: #607595;
        margin-bottom: 0;
    }

    .level-number {
        color: #ea580c;
        font-size: clamp(2rem, 3vw, 3rem);
        font-weight: 700;
        white-space: nowrap;
    }

    .level-number small {
        color: #607595;
        font-size: 0.72em;
        font-weight: 600;
    }

    .level-progress {
        height: 15px;
        border-radius: 999px;
        background: #e9eef6;
        overflow: hidden;
    }

    .level-progress .progress-bar {
        border-radius: 999px;
        background: linear-gradient(90deg, #f97316, #ea580c);
    }

    .history-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .history-title {
        font-size: clamp(2rem, 3vw, 2.8rem);
        font-weight: 700;
        color: #111827;
        margin-bottom: 0;
    }

    .history-link {
        color: #ea580c;
        text-decoration: none;
        font-weight: 600;
    }

    .history-link:hover {
        color: #c94809;
    }

    .progress-history-card .card-body {
        padding: 0;
    }

    .progress-history-table {
        margin: 0;
    }

    .progress-history-table thead th {
        background: #f5f8fc;
        color: #566b8e;
        border-bottom: 1px solid #e3ebf6;
        font-size: 0.86rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
        padding: 0.95rem 1.35rem;
        white-space: nowrap;
    }

    .progress-history-table tbody td {
        border-bottom: 1px solid #e9eff8;
        padding: 0.95rem 1.35rem;
        color: #24344f;
        vertical-align: middle;
    }

    .progress-history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .activity-cell {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: inline-grid;
        place-items: center;
        font-weight: 700;
        font-size: 0.88rem;
        flex: 0 0 auto;
    }

    .activity-icon.success {
        background: #dff4e9;
        color: #089467;
    }

    .activity-icon.danger {
        background: #fde8ea;
        color: #dd303c;
    }

    .value-cell {
        font-weight: 700;
        white-space: nowrap;
    }

    .value-cell.positive {
        color: #10b981;
    }

    .value-cell.negative {
        color: #ef4444;
    }

    .progress-empty {
        padding: 1.2rem 1.35rem;
        color: #6d7f99;
    }

    .progress-footer {
        border-top: 1px solid #d9e2ef;
        margin-top: 2.4rem;
        padding-top: 1.2rem;
        color: #7a8ead;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        color: #516584;
        font-weight: 700;
    }

    .footer-brand-icon {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        display: inline-grid;
        place-items: center;
        background: #bac6d8;
        color: #ffffff;
        font-size: 0.65rem;
    }

    .footer-links {
        display: inline-flex;
        align-items: center;
        gap: 1.3rem;
    }

    .footer-links a {
        color: #7a8ead;
        text-decoration: none;
    }

    .footer-links a:hover {
        color: #566b8e;
    }

    @media (max-width: 991px) {
        .history-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .level-header {
            flex-direction: column;
        }

        .progress-history-table thead {
            display: none;
        }

        .progress-history-table,
        .progress-history-table tbody,
        .progress-history-table tr,
        .progress-history-table td {
            display: block;
            width: 100%;
        }

        .progress-history-table tr {
            border-bottom: 1px solid #e9eff8;
        }

        .progress-history-table tbody td {
            border-bottom: none;
            padding: 0.45rem 1rem;
        }

        .progress-history-table tbody td:last-child {
            padding-bottom: 0.9rem;
        }

        .progress-footer {
            justify-content: center;
            text-align: center;
        }
    }
</style>

<div class="progress-page">
    <div class="mb-4">
        <h1 class="progress-title">Progresso</h1>
        <p class="progress-subtitle">Sua economia de XP e consistencia diaria.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="card progress-stat-card h-100">
                <div class="card-body">
                    <div class="stat-head">
                        <span>Nivel</span>
                        <span class="stat-icon">Lv</span>
                    </div>
                    <p class="stat-value"><?= e((string) $level) ?></p>
                    <p class="stat-sub">-- Sem alteracao</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="card progress-stat-card h-100">
                <div class="card-body">
                    <div class="stat-head">
                        <span>XP Total</span>
                        <span class="stat-icon">XP</span>
                    </div>
                    <p class="stat-value"><?= e($fmtNumber($totalXp)) ?> XP</p>
                    <p class="stat-sub <?= $todayXp >= 0 ? 'success' : 'danger' ?>">
                        <?= $todayXp >= 0 ? '+' : '-' ?><?= e($fmtNumber(abs($todayXp))) ?> XP hoje
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="card progress-stat-card h-100">
                <div class="card-body">
                    <div class="stat-head">
                        <span>Sequencia Atual</span>
                        <span class="stat-icon">St</span>
                    </div>
                    <p class="stat-value"><?= e((string) $currentStreak) ?> dias</p>
                    <p class="stat-sub success">+<?= e((string) max(0, $currentStreak * 2)) ?> XP bonus ativo</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="card progress-stat-card h-100">
                <div class="card-body">
                    <div class="stat-head">
                        <span>Melhor Sequencia</span>
                        <span class="stat-icon">Top</span>
                    </div>
                    <p class="stat-value"><?= e((string) $bestStreak) ?> dias</p>
                    <p class="stat-sub">Recorde pessoal</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card progress-level-card mb-4">
        <div class="card-body">
            <div class="level-header">
                <div>
                    <?php if ($nextXp === null): ?>
                        <h2 class="level-title mb-1">Nivel maximo alcancado</h2>
                        <p class="level-subtitle">Voce completou todos os niveis atuais.</p>
                    <?php else: ?>
                        <h2 class="level-title mb-1">Progresso para o Nivel <?= e((string) ($level + 1)) ?></h2>
                        <p class="level-subtitle">Voce esta quase la! Mantenha o foco.</p>
                    <?php endif; ?>
                </div>

                <?php if ($nextXp === null): ?>
                    <div class="level-number">100% <small>/ completo</small></div>
                <?php else: ?>
                    <div class="level-number"><?= e((string) $progressPercent) ?>% <small>/ <?= e($fmtNumber($remainingXp)) ?> XP restantes</small></div>
                <?php endif; ?>
            </div>

            <div class="progress level-progress">
                <div class="progress-bar" style="width: <?= e((string) $progressPercent) ?>%"></div>
            </div>
        </div>
    </div>

    <div class="history-head">
        <h2 class="history-title">Historico de XP Recente</h2>
        <a href="<?= e(route_url('/focus')) ?>" class="history-link">Ver tudo -></a>
    </div>

    <div class="card progress-history-card">
        <?php if (empty($progress['recent_xp'])): ?>
            <p class="progress-empty mb-0">Ainda nao ha eventos de XP.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table progress-history-table align-middle">
                    <thead>
                    <tr>
                        <th>Data</th>
                        <th>Atividade</th>
                        <th class="text-end">Valor</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($progress['recent_xp'] as $item): ?>
                        <?php
                        $amount = (int) $item['amount'];
                        $isPositive = $amount >= 0;

                        $meta = $reasonMeta[$item['reason']] ?? [
                            'label' => ucwords(str_replace('_', ' ', (string) $item['reason'])),
                            'icon' => $isPositive ? '+' : '-',
                            'tone' => $isPositive ? 'success' : 'danger',
                        ];
                        ?>
                        <tr>
                            <td><?= e($formatDate((string) $item['created_at'])) ?></td>
                            <td>
                                <div class="activity-cell">
                                    <span class="activity-icon <?= e($meta['tone']) ?>"><?= e($meta['icon']) ?></span>
                                    <span><?= e($meta['label']) ?></span>
                                </div>
                            </td>
                            <td class="text-end value-cell <?= $isPositive ? 'positive' : 'negative' ?>">
                                <?= $isPositive ? '+' : '-' ?><?= e($fmtNumber(abs($amount))) ?> XP
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="progress-footer">
        <div class="footer-brand">
            <span class="footer-brand-icon">OO</span>
            <span>FocusOS</span>
        </div>
        <div>&copy; 2024 FocusOS. Gamificando sua produtividade.</div>
        <div class="footer-links">
            <a href="#">Privacidade</a>
            <a href="#">Suporte</a>
        </div>
    </div>
</div>
