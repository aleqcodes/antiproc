<?php
declare(strict_types=1);

$monthNames = [
    '01' => 'Janeiro',
    '02' => 'Fevereiro',
    '03' => 'Marco',
    '04' => 'Abril',
    '05' => 'Maio',
    '06' => 'Junho',
    '07' => 'Julho',
    '08' => 'Agosto',
    '09' => 'Setembro',
    '10' => 'Outubro',
    '11' => 'Novembro',
    '12' => 'Dezembro',
];

$todayIso = date('Y-m-d');
$todayLabel = 'Hoje, ' . date('d') . ' de ' . ($monthNames[date('m')] ?? date('m')) . ' de ' . date('Y');

$xpToday = (int) ($today['xp_today'] ?? 0);
$completedSessions = (int) ($today['completed_sessions'] ?? 0);
$focusedMinutes = (int) ($today['focused_minutes'] ?? 0);
$abandonmentRate = (float) ($today['abandonment_rate'] ?? 0);

$abandonmentValue = (int) round(max(0, min(100, $abandonmentRate)));
$sessionTarget = 8;

$mitTitle = $candidate !== null ? (string) $candidate['task']['title'] : 'Nenhuma tarefa ativa';
$mitStep = $candidate !== null ? (string) $candidate['step']['title'] : 'Crie uma tarefa e adicione micro-passos para destravar foco.';
$mitProgress = $candidate !== null ? 45 : 0;
?>

<style>
    body {
        background: #f3f5f9;
    }

    .navbar {
        background: #ffffff !important;
        border-bottom: 1px solid #dce4f1 !important;
    }

    .navbar .container {
        position: relative;
        padding-right: 3.4rem;
    }

    .navbar .container::after {
        content: 'o';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #eef3fb;
        color: #5f7394;
        display: inline-grid;
        place-items: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .navbar .navbar-brand {
        color: #0f172a;
        font-size: 1.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .navbar .navbar-brand::before {
        content: 'F';
        width: 34px;
        height: 34px;
        border-radius: 11px;
        background: #2563eb;
        color: #ffffff;
        display: inline-grid;
        place-items: center;
        font-size: 1rem;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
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
        color: #2563eb;
        border-bottom-color: #2563eb;
    }

    .dashboard-page {
        margin-top: 0;
    }

    .dash-title {
        font-size: clamp(1.8rem, 2.6vw, 2.5rem);
        letter-spacing: -0.02em;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.22rem;
    }

    .dash-subtitle {
        color: #5f7394;
        font-size: 0.98rem;
        margin-bottom: 0;
    }

    .dash-top-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .date-chip {
        border-radius: 999px;
        background: #ecf2fb;
        color: #7b8ea8;
        padding: 0.35rem 0.8rem;
        font-size: 0.88rem;
        white-space: nowrap;
    }

    .focus-btn {
        border-radius: 12px;
        padding: 0.52rem 1.2rem;
        font-weight: 700;
        box-shadow: 0 8px 22px rgba(37, 99, 235, 0.25);
    }

    .dash-mit-card,
    .dash-xp-card,
    .dash-small-card,
    .dash-week-card {
        border: 1px solid #d9e2ef;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .dash-mit-card {
        background: #edf3fd;
    }

    .dash-mit-card .card-body {
        padding: 0.95rem 1.1rem;
    }

    .mit-pill {
        display: inline-flex;
        border-radius: 6px;
        background: #245dd8;
        color: #ffffff;
        padding: 0.22rem 0.58rem;
        font-size: 0.74rem;
        letter-spacing: 0.06em;
        font-weight: 700;
        margin-bottom: 0.55rem;
    }

    .mit-title {
        color: #0f172a;
        font-size: clamp(1.45rem, 2vw, 2rem);
        font-weight: 700;
        margin-bottom: 0.2rem;
    }

    .mit-step {
        font-size: 0.98rem;
        color: #4d6588;
        margin-bottom: 0.55rem;
    }

    .mit-step strong {
        color: #0f172a;
    }

    .mit-divider {
        height: 1px;
        background: #d4e0f2;
        margin-bottom: 0.45rem;
    }

    .mit-progress-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.84rem;
        color: #315fa3;
        font-weight: 600;
        margin-bottom: 0.32rem;
    }

    .mit-progress {
        height: 8px;
        border-radius: 999px;
        background: #cfe0f8;
        overflow: hidden;
    }

    .mit-progress .progress-bar {
        background: #245dd8;
    }

    .dash-xp-card .card-body {
        padding: 0.95rem 1rem;
        text-align: center;
    }

    .xp-title {
        color: #7b8ea8;
        letter-spacing: 0.08em;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 0.32rem;
    }

    .xp-value {
        font-size: clamp(2.2rem, 3vw, 3.2rem);
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.35rem;
    }

    .xp-value.positive {
        color: #16a34a;
    }

    .xp-value.negative {
        color: #ef4444;
    }

    .xp-status-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        display: inline-block;
        margin-left: 0.25rem;
        transform: translateY(-0.45rem);
        border: 3px solid #ffe8ea;
    }

    .xp-status-dot.positive {
        background: #10b981;
    }

    .xp-status-dot.negative {
        background: #ef4444;
    }

    .xp-help {
        color: #8a9ab2;
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    .dash-small-card .card-body {
        padding: 0.95rem 1rem;
    }

    .small-label {
        color: #5f7394;
        font-size: 0.96rem;
        margin-bottom: 0.3rem;
    }

    .small-value {
        color: #0f172a;
        font-size: clamp(2rem, 2.5vw, 2.8rem);
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0;
    }

    .small-value-inline {
        color: #0f172a;
        font-size: clamp(2rem, 2.5vw, 2.8rem);
        font-weight: 700;
        line-height: 1;
    }

    .small-muted {
        color: #8aa0be;
        font-size: 0.95rem;
    }

    .abandon-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .abandon-ring {
        --val: 0;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: conic-gradient(#ef4444 calc(var(--val) * 1%), #f0f3f8 0);
        display: inline-grid;
        place-items: center;
        flex: 0 0 auto;
    }

    .abandon-ring::before {
        content: '';
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ffffff;
    }

    .dash-week-card .card-header {
        background: #ffffff;
        border-bottom: 1px solid #dfe7f4;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .week-title {
        font-size: clamp(1.3rem, 1.9vw, 1.8rem);
        color: #0f172a;
        font-weight: 700;
        margin-bottom: 0;
    }

    .week-link {
        color: #245dd8;
        text-decoration: none;
        font-weight: 600;
    }

    .week-link:hover {
        color: #1f4db4;
    }

    .week-table {
        margin: 0;
    }

    .week-table thead th {
        background: #f5f8fc;
        color: #596f91;
        font-size: 0.74rem;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        font-weight: 700;
        border-bottom: 1px solid #dfe7f4;
        padding: 0.58rem 0.9rem;
        white-space: nowrap;
    }

    .week-table tbody td {
        color: #2b3f5d;
        border-bottom: 1px solid #e7edf7;
        padding: 0.5rem 0.9rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .week-table tbody tr:last-child td {
        border-bottom: none;
    }

    .today-row td:first-child {
        color: #245dd8;
        font-weight: 700;
    }

    .perf-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 8px;
        padding: 0.18rem 0.56rem;
        font-size: 0.82rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .perf-pill.neutral {
        background: #edf2f9;
        color: #93a4be;
    }

    .perf-pill.positive {
        background: #dcf6ea;
        color: #0f9f67;
    }

    .perf-pill.negative {
        background: #fde8ea;
        color: #dc3545;
    }

    .dash-footer {
        border-top: 1px solid #d9e2ef;
        margin-top: 0.7rem;
        padding-top: 0.55rem;
        text-align: center;
        color: #7a8ead;
        font-size: 0.8rem;
    }

    .dash-row-top,
    .dash-row-mit,
    .dash-row-kpis {
        flex: 0 0 auto;
    }

    .dash-week-flex {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .dash-week-flex .table-responsive {
        flex: 1 1 auto;
        overflow: hidden;
    }

    @media (min-width: 1200px) {
        body {
            overflow: hidden;
        }

        main.container.py-4 {
            padding-top: 0.55rem !important;
            padding-bottom: 0.55rem !important;
        }

        .dashboard-page {
            min-height: calc(100dvh - 92px);
            height: calc(100dvh - 92px);
            display: flex;
            flex-direction: column;
        }
    }

    @media (max-width: 991px) {
        body {
            overflow-y: auto;
        }

        .dashboard-page {
            min-height: 0;
            height: auto;
            display: block;
        }

        .dash-top-actions {
            justify-content: flex-start;
            margin-top: 0.85rem;
        }

        .abandon-wrap {
            align-items: flex-end;
        }

        .dash-week-card .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .week-table thead {
            display: none;
        }

        .week-table,
        .week-table tbody,
        .week-table tr,
        .week-table td {
            display: block;
            width: 100%;
        }

        .week-table tbody td {
            border-bottom: none;
            padding: 0.35rem 1rem;
        }

        .week-table tr {
            border-bottom: 1px solid #e7edf7;
            padding: 0.55rem 0;
        }
    }
</style>

<div class="dashboard-page">
    <div class="row g-3 align-items-end mb-2 dash-row-top">
        <div class="col-lg-7">
            <h1 class="dash-title">Centro de comando diario</h1>
            <p class="dash-subtitle">Uma missao por vez e consequencias visiveis.</p>
        </div>
        <div class="col-lg-5">
            <div class="dash-top-actions">
                <span class="date-chip"><?= e($todayLabel) ?></span>
                <a href="<?= e(route_url('/focus')) ?>" class="btn btn-primary focus-btn">Ir para foco &raquo;</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-2 dash-row-mit">
        <div class="col-lg-8">
            <div class="card dash-mit-card h-100">
                <div class="card-body">
                    <span class="mit-pill">MIT ATUAL</span>
                    <h2 class="mit-title"><?= e($mitTitle) ?></h2>
                    <p class="mit-step"><strong>&rsaquo; Proximo micro-passo:</strong> <?= e($mitStep) ?></p>
                    <div class="mit-divider"></div>

                    <div class="mit-progress-head">
                        <span>Progresso da tarefa: <?= e((string) $mitProgress) ?>%</span>
                        <span></span>
                    </div>
                    <div class="progress mit-progress">
                        <div class="progress-bar" style="width: <?= e((string) $mitProgress) ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card dash-xp-card h-100">
                <div class="card-body">
                    <p class="xp-title">XP DE HOJE</p>
                    <p class="xp-value <?= $xpToday >= 0 ? 'positive' : 'negative' ?>">
                        <?= $xpToday >= 0 ? '+' : '' ?><?= e((string) $xpToday) ?>
                        <span class="xp-status-dot <?= $xpToday >= 0 ? 'positive' : 'negative' ?>"></span>
                    </p>
                    <?php if ($xpToday < 0): ?>
                        <p class="xp-help">Voce esta abaixo da meta diaria. Complete uma sessao para recuperar XP.</p>
                    <?php else: ?>
                        <p class="xp-help">Bom ritmo hoje. Continue para aumentar sua ofensiva.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-2 dash-row-kpis">
        <div class="col-lg-4">
            <div class="card dash-small-card h-100">
                <div class="card-body">
                    <p class="small-label">Sessoes concluidas</p>
                    <p class="small-value-inline mb-0"><?= e((string) $completedSessions) ?></p>
                    <span class="small-muted"> / <?= e((string) $sessionTarget) ?> sessoes</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card dash-small-card h-100">
                <div class="card-body">
                    <p class="small-label">Minutos focados</p>
                    <p class="small-value-inline mb-0"><?= e((string) $focusedMinutes) ?></p>
                    <span class="small-muted"> min</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card dash-small-card h-100">
                <div class="card-body">
                    <p class="small-label">Taxa de abandono</p>
                    <div class="abandon-wrap">
                        <p class="small-value mb-0"><?= e((string) $abandonmentValue) ?>%</p>
                        <span class="abandon-ring" style="--val: <?= e((string) $abandonmentValue) ?>"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dash-week-card dash-week-flex">
        <div class="card-header">
            <h2 class="week-title">Ultimos 7 dias</h2>
            <a href="<?= e(route_url('/progress')) ?>" class="week-link">Ver relatorio detalhado</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle week-table">
                <thead>
                <tr>
                    <th>Dia</th>
                    <th>Sessoes</th>
                    <th>Minutos focados</th>
                    <th class="text-end">Performance</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($week as $row): ?>
                    <?php
                    $day = (string) $row['day'];
                    $isToday = $day === $todayIso;

                    $perfLabel = 'N/A';
                    $perfTone = 'neutral';

                    if ($isToday && $xpToday !== 0) {
                        $perfTone = $xpToday > 0 ? 'positive' : 'negative';
                        $perfLabel = ($xpToday > 0 ? '+' : '') . (string) $xpToday . ' XP';
                    }

                    $dayLabel = $day . ($isToday ? ' (Hoje)' : '');
                    ?>
                    <tr class="<?= $isToday ? 'today-row' : '' ?>">
                        <td><?= e($dayLabel) ?></td>
                        <td><?= e((string) $row['completed_sessions']) ?></td>
                        <td><?= e((string) $row['focused_minutes']) ?></td>
                        <td class="text-end">
                            <span class="perf-pill <?= e($perfTone) ?>"><?= e($perfLabel) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="dash-footer">&copy; <?= e(date('Y')) ?> FocusOS. Otimize sua mente, maximize seu tempo.</div>
</div>
