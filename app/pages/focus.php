<?php
declare(strict_types=1);

$remainingSeconds = null;
$sessionTotalSeconds = null;
$sessionProgress = 0;

if ($activeSession !== null) {
    $sessionTotalSeconds = max(1, ((int) $activeSession['planned_minutes']) * 60);
    $startTimestamp = strtotime((string) $activeSession['start_at']);

    if ($startTimestamp === false) {
        $remainingSeconds = $sessionTotalSeconds;
    } else {
        $rawRemaining = $sessionTotalSeconds - (time() - $startTimestamp);
        $remainingSeconds = max(0, min($sessionTotalSeconds, $rawRemaining));
    }

    $elapsed = $sessionTotalSeconds - $remainingSeconds;
    $sessionProgress = (int) round(($elapsed / $sessionTotalSeconds) * 100);
    $sessionProgress = max(0, min(100, $sessionProgress));
}

$stateLabel = 'PRONTO';
$stateMode = 'Modo Foco';

if ($activeSession !== null) {
    $stateLabel = 'SESSAO ATIVA';
} elseif ($cooldownUntil !== null) {
    $stateLabel = 'COOLDOWN';
    $stateMode = 'Recuperacao';
} elseif ($candidate !== null) {
    $stateLabel = 'PREPARANDO';
}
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
        color: #2563eb;
        border-bottom-color: #2563eb;
    }

    .focus-page {
        margin-top: 0;
        min-height: calc(100dvh - 128px);
        height: calc(100dvh - 128px);
        display: flex;
        flex-direction: column;
    }

    .focus-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.55rem;
    }

    .focus-brand {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        font-size: 1.9rem;
    }

    .focus-brand-badge {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: inline-grid;
        place-items: center;
        background: #2563eb;
        color: #ffffff;
        font-size: 1.1rem;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35);
    }

    .focus-session-chip {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #4f6381;
    }

    .focus-session-chip small {
        display: block;
        font-size: 0.76rem;
        letter-spacing: 0.11em;
        font-weight: 600;
    }

    .focus-session-chip strong {
        display: block;
        color: #1f56d8;
        font-size: 1rem;
        font-weight: 700;
    }

    .focus-session-dot {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 3px solid #efc5a3;
        background: #d7e6ff;
        display: inline-grid;
        place-items: center;
        color: #113c9e;
        font-size: 0.88rem;
        font-weight: 700;
    }

    .focus-divider {
        height: 1px;
        background: #dce4f1;
        margin-bottom: 0.9rem;
    }

    .focus-content-row {
        flex: 1;
        min-height: 0;
        --bs-gutter-x: 1rem;
        --bs-gutter-y: 1rem;
    }

    .focus-content-row > [class*='col-'] {
        min-height: 0;
        display: flex;
    }

    .focus-side-column {
        flex-direction: column;
        gap: 1rem;
    }

    .focus-side-column .card {
        margin-bottom: 0 !important;
    }

    .focus-main-card,
    .focus-side-card,
    .focus-tip-card,
    .focus-break-card {
        border-radius: 16px;
        border: 1px solid #d9e2ef;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .focus-main-card {
        background: #ffffff;
    }

    .focus-main-card .card-body {
        padding: 1.4rem 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .focus-label {
        text-align: center;
        font-size: 0.82rem;
        letter-spacing: 0.11em;
        color: #7386a6;
        font-weight: 600;
        margin-bottom: 0.35rem;
    }

    .focus-task-title {
        text-align: center;
        color: #0f172a;
        font-size: clamp(1.9rem, 3.1vw, 2.6rem);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .focus-step {
        text-align: center;
        color: #2563eb;
        font-size: 1rem;
        margin-bottom: 0;
    }

    .focus-ring {
        --progress: 0;
        width: min(300px, 67%);
        aspect-ratio: 1 / 1;
        margin: 0.9rem auto 0.85rem;
        border-radius: 50%;
        padding: 8px;
        transform: rotate(-90deg);
        background: conic-gradient(#2563eb calc(var(--progress) * 1%), #e5ebf4 0);
        display: grid;
        place-items: center;
    }

    .focus-ring-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #ffffff;
        transform: rotate(90deg);
        display: grid;
        place-items: center;
        text-align: center;
        border: 1px solid #ebf1f8;
    }

    .focus-time {
        color: #0f1b3c;
        font-size: clamp(2.8rem, 5.4vw, 4.8rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1;
    }

    .focus-time-label {
        margin-top: 0.45rem;
        margin-bottom: 0;
        font-size: 0.82rem;
        letter-spacing: 0.06em;
        color: #8495ad;
        font-weight: 600;
    }

    .focus-progress-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.35rem;
        margin-bottom: 0.4rem;
        color: #607595;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .focus-progress-head span:last-child {
        color: #2563eb;
    }

    .focus-progress-bar {
        height: 10px;
        background: #e3ebf6;
        border-radius: 999px;
        overflow: hidden;
    }

    .focus-progress-bar .progress-bar {
        border-radius: 999px;
        background: linear-gradient(90deg, #2563eb, #1f56d8);
    }

    .focus-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .focus-btn {
        min-width: 185px;
        border-radius: 14px;
        font-size: 1rem;
        font-weight: 600;
        padding: 0.65rem 1.1rem;
    }

    .focus-btn-complete {
        background: #22c55e;
        border: 1px solid #22c55e;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(34, 197, 94, 0.25);
    }

    .focus-btn-complete:hover {
        background: #1eb154;
        border-color: #1eb154;
        color: #ffffff;
    }

    .focus-btn-fail {
        background: #ffffff;
        border: 2px solid #fac9cd;
        color: #dc3545;
    }

    .focus-btn-fail:hover {
        background: #fff1f3;
        border-color: #f5a4ab;
        color: #c62836;
    }

    .focus-warning {
        margin-top: 0.7rem;
        margin-bottom: 0;
    }

    .focus-side-card,
    .focus-tip-card,
    .focus-break-card {
        background: #ffffff;
    }

    .focus-side-card .card-body,
    .focus-tip-card .card-body,
    .focus-break-card .card-body {
        padding: 1rem 1.1rem;
    }

    .focus-side-title {
        font-size: 0.95rem;
        letter-spacing: 0.08em;
        font-weight: 700;
        color: #607595;
        margin-bottom: 0.7rem;
    }

    .focus-stat-row {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }

    .focus-stat-row + .focus-stat-row {
        margin-top: 0.7rem;
    }

    .focus-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #e6eefc;
        color: #1f56d8;
        display: inline-grid;
        place-items: center;
        font-size: 0.88rem;
        font-weight: 700;
        flex: 0 0 auto;
    }

    .focus-stat-label {
        margin: 0;
        font-size: 0.78rem;
        letter-spacing: 0.05em;
        color: #7a8eab;
        font-weight: 600;
    }

    .focus-stat-value {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
    }

    .focus-tip-card {
        background: #f4f7ff;
        border-color: #d7e2fb;
        min-height: 150px;
        flex: 1;
        position: relative;
        overflow: hidden;
    }

    .focus-tip-card::after {
        content: '';
        position: absolute;
        right: -16px;
        bottom: -16px;
        width: 84px;
        height: 84px;
        border-radius: 50%;
        background: rgba(55, 101, 219, 0.1);
    }

    .focus-tip-title {
        color: #1f56d8;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 0.45rem;
    }

    .focus-tip-text {
        color: #4d6da5;
        font-size: 0.95rem;
        margin-bottom: 0;
        line-height: 1.45;
    }

    .focus-break-card {
        background: radial-gradient(circle at top right, #112a66 0%, #0a1a43 52%, #06112f 100%);
        border-color: #0a1a43;
        color: #f4f8ff;
    }

    .focus-break-label {
        margin: 0;
        font-size: 0.86rem;
        letter-spacing: 0.18em;
        color: rgba(228, 238, 255, 0.82);
        font-weight: 700;
    }

    .focus-break-time {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0.2rem 0;
    }

    .focus-break-text {
        margin: 0;
        color: rgba(223, 234, 255, 0.76);
        max-width: 250px;
        font-size: 0.88rem;
    }

    .focus-empty-state {
        text-align: center;
        padding: 1.8rem 1.2rem;
    }

    .focus-empty-state h2 {
        color: #0f172a;
        font-size: 1.65rem;
        margin-bottom: 0.45rem;
    }

    .focus-empty-state p {
        color: #5e7393;
        margin-bottom: 0.95rem;
    }

    .focus-footer {
        border-top: 1px solid #d9e2ef;
        margin-top: 0.9rem;
        padding-top: 0.65rem;
        text-align: center;
        color: #7a8ead;
        font-size: 0.8rem;
    }

    @media (min-width: 1200px) {
        body {
            overflow: hidden;
        }

        main.container.py-4 {
            padding-top: 0.8rem !important;
            padding-bottom: 0.8rem !important;
        }
    }

    @media (max-width: 1199px) {
        body {
            overflow-y: auto;
        }

        .focus-page {
            min-height: 0;
            height: auto;
        }

        .focus-content-row {
            min-height: 0;
        }
    }

    @media (max-width: 991px) {
        .focus-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .focus-session-chip {
            align-self: stretch;
            justify-content: space-between;
        }

        .focus-actions {
            flex-direction: column;
        }

        .focus-btn {
            width: 100%;
        }

        .focus-main-card .card-body {
            padding: 1.45rem;
        }

        .focus-footer {
            margin-top: 1.4rem;
        }
    }
</style>

<div class="focus-page">
    <div class="focus-top">
        <div class="focus-brand">
            <span class="focus-brand-badge">OO</span>
            <span>FocusOS</span>
        </div>

        <div class="focus-session-chip">
            <div>
                <small><?= e($stateLabel) ?></small>
                <strong><?= e($stateMode) ?></strong>
            </div>
            <span class="focus-session-dot">ON</span>
        </div>
    </div>

    <div class="focus-divider"></div>

    <div class="row g-4 focus-content-row">
        <div class="col-xl-8">
            <div class="card focus-main-card h-100">
                <div class="card-body">
                    <?php if ($activeSession !== null): ?>
                        <p class="focus-label">TAREFA ATUAL (MIT)</p>
                        <h1 class="focus-task-title"><?= e($activeSession['task_title']) ?></h1>
                        <p class="focus-step">&crarr; Micro-passo: <?= e($activeSession['step_title']) ?></p>

                        <div class="focus-ring" data-focus-ring style="--progress: <?= e((string) $sessionProgress) ?>;">
                            <div class="focus-ring-inner">
                                <div
                                    class="focus-time"
                                    data-session-timer
                                    data-remaining-seconds="<?= e((string) ($remainingSeconds ?? 0)) ?>"
                                    data-total-seconds="<?= e((string) ($sessionTotalSeconds ?? 1)) ?>"
                                >
                                    00:00
                                </div>
                                <p class="focus-time-label">MINUTOS RESTANTES</p>
                            </div>
                        </div>

                        <div class="focus-progress-head">
                            <span>Progresso da sessao</span>
                            <span data-session-progress-value><?= e((string) $sessionProgress) ?>%</span>
                        </div>
                        <div class="progress focus-progress-bar">
                            <div class="progress-bar" data-session-progress-bar style="width: <?= e((string) $sessionProgress) ?>%;"></div>
                        </div>

                        <div class="focus-actions">
                            <form method="post" action="<?= e(route_url('/focus/complete')) ?>">
                                <?= csrf_input() ?>
                                <input type="hidden" name="session_id" value="<?= e($activeSession['id']) ?>">
                                <button class="btn focus-btn focus-btn-complete" type="submit">Concluir sessao</button>
                            </form>

                            <form method="post" action="<?= e(route_url('/focus/fail')) ?>">
                                <?= csrf_input() ?>
                                <input type="hidden" name="session_id" value="<?= e($activeSession['id']) ?>">
                                <button class="btn focus-btn focus-btn-fail" type="submit">Abandonar</button>
                            </form>
                        </div>

                        <div class="alert alert-warning focus-warning" data-visibility-warning hidden>
                            Voce saiu da aba. Volte agora para proteger sua sequencia.
                        </div>

                    <?php elseif ($cooldownUntil !== null): ?>
                        <div class="focus-empty-state">
                            <p class="focus-label mb-2">SISTEMA EM COOLDOWN</p>
                            <h2>Recupere o ritmo</h2>
                            <p>Novo inicio liberado em <strong><?= e($cooldownUntil) ?></strong>.</p>
                            <a class="btn btn-primary" href="<?= e(route_url('/tasks')) ?>">Revisar tarefas</a>
                        </div>

                    <?php elseif ($candidate !== null): ?>
                        <p class="focus-label">PROXIMA MISSAO (MIT)</p>
                        <h1 class="focus-task-title"><?= e($candidate['task']['title']) ?></h1>
                        <p class="focus-step">&crarr; Micro-passo: <?= e($candidate['step']['title']) ?></p>

                        <div class="focus-empty-state pb-0">
                            <form method="post" action="<?= e(route_url('/focus/start')) ?>" data-autostart-form data-autostart-seconds="<?= e($autoStartSeconds) ?>">
                                <?= csrf_input() ?>
                                <div class="alert alert-primary mb-3">
                                    Inicio automatico em <strong data-autostart-counter><?= e($autoStartSeconds) ?></strong>s
                                </div>
                                <button class="btn btn-primary btn-lg" type="submit">Iniciar agora</button>
                            </form>
                        </div>

                    <?php else: ?>
                        <div class="focus-empty-state">
                            <p class="focus-label mb-2">SEM TAREFAS PRONTAS</p>
                            <h2>Nada para focar agora</h2>
                            <p>Crie uma tarefa com micro-passos para iniciar o modo foco.</p>
                            <a class="btn btn-primary" href="<?= e(route_url('/tasks')) ?>">Ir para tarefas</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4 focus-side-column">
            <div class="card focus-side-card">
                <div class="card-body">
                    <h2 class="focus-side-title">ESTATISTICAS ATUAIS</h2>

                    <div class="focus-stat-row">
                        <span class="focus-stat-icon">Lv</span>
                        <div>
                            <p class="focus-stat-label">NIVEL</p>
                            <p class="focus-stat-value">Level <?= e((string) $progress['level']) ?></p>
                        </div>
                    </div>

                    <div class="focus-stat-row">
                        <span class="focus-stat-icon">XP</span>
                        <div>
                            <p class="focus-stat-label">XP TOTAL</p>
                            <p class="focus-stat-value"><?= e((string) $progress['total_xp']) ?> XP</p>
                        </div>
                    </div>

                    <div class="focus-stat-row">
                        <span class="focus-stat-icon">St</span>
                        <div>
                            <p class="focus-stat-label">OFENSIVA</p>
                            <p class="focus-stat-value"><?= e((string) $progress['current_streak']) ?> dias</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card focus-tip-card">
                <div class="card-body">
                    <h3 class="focus-tip-title">Dica de Foco</h3>
                    <p class="focus-tip-text">Mantenha o celular fora de vista para reduzir carga cognitiva. Voce consegue.</p>
                </div>
            </div>

            <div class="card focus-break-card">
                <div class="card-body">
                    <p class="focus-break-label">PROXIMA PAUSA</p>
                    <p class="focus-break-time">05:00</p>
                    <p class="focus-break-text">Pausa curta recomendada apos esta sessao.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="focus-footer">&copy; 2024 FocusOS - Design imersivo ativado</div>
</div>
