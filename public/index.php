<?php
declare(strict_types=1);

$bootstrap = require __DIR__ . '/../app/bootstrap.php';
$db = $bootstrap['db'];
$config = $bootstrap['config'];
$userId = (int) $bootstrap['user_id'];

$route = normalize_route((string) ($_GET['r'] ?? '/dashboard'));
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($method === 'POST') {
    try {
        if ($route === '/tasks/create') {
            require_csrf_or_abort();

            $taskId = task_create(
                $db,
                $userId,
                (string) ($_POST['title'] ?? ''),
                (int) ($_POST['priority'] ?? 3),
                (int) ($_POST['est_minutes'] ?? 25),
                (string) ($_POST['energy'] ?? 'medium')
            );

            $firstStep = trim((string) ($_POST['first_step'] ?? ''));
            if ($firstStep !== '') {
                task_add_step($db, $taskId, $firstStep);
            }

            flash_set('success', 'Tarefa criada com sucesso.');
            redirect_to('/tasks');
        }

        if ($route === '/tasks/step/add') {
            require_csrf_or_abort();

            $taskId = (int) ($_POST['task_id'] ?? ($_GET['task_id'] ?? 0));
            $task = task_find($db, $userId, $taskId);
            if ($task === null) {
                throw new RuntimeException('Tarefa nao encontrada.');
            }

            task_add_step($db, $taskId, (string) ($_POST['step_title'] ?? ''));
            flash_set('success', 'Passo adicionado com sucesso.');
            redirect_to('/tasks', ['task_id' => $taskId]);
        }

        if ($route === '/tasks/status') {
            require_csrf_or_abort();

            $taskId = (int) ($_POST['task_id'] ?? 0);
            $status = (string) ($_POST['status'] ?? 'backlog');
            task_set_status($db, $userId, $taskId, $status);

            flash_set('success', 'Status da tarefa atualizado.');
            redirect_to('/tasks');
        }

        if ($route === '/focus/start') {
            require_csrf_or_abort();

            if (focus_active_session($db, $userId) !== null) {
                throw new RuntimeException('Ja existe uma sessao em andamento.');
            }
            if (cooldown_until($db, $userId) !== null) {
                throw new RuntimeException('Cooldown ativo. Aguarde para iniciar novamente.');
            }

            $candidate = task_pick_with_step($db, $userId);
            if ($candidate === null) {
                throw new RuntimeException('Nenhuma tarefa pronta para o modo foco.');
            }

            $taskId = (int) $candidate['task']['id'];
            $stepId = (int) $candidate['step']['id'];
            task_set_status($db, $userId, $taskId, 'active');

            if ((int) $candidate['task']['est_minutes'] <= 2) {
                task_mark_step_done($db, $stepId);
                if (!task_has_pending_steps($db, $taskId)) {
                    task_set_status($db, $userId, $taskId, 'done');
                }
                gamification_on_session_completed($db, $userId);
                flash_set('success', 'Micro-tarefa auto concluida pela regra dos 2 minutos.');
                redirect_to('/focus');
            }

            focus_start_session($db, $userId, $taskId, $stepId, (int) $config['focus_minutes']);
            flash_set('success', 'Sessao de foco iniciada.');
            redirect_to('/focus');
        }

        if ($route === '/focus/complete') {
            require_csrf_or_abort();

            $sessionId = (int) ($_POST['session_id'] ?? 0);
            $session = focus_find_open_session($db, $userId, $sessionId);
            if ($session === null) {
                throw new RuntimeException('Sessao nao encontrada.');
            }

            if (focus_session_is_paused($session)) {
                focus_resume_session($db, $session);
                $session = focus_find_open_session($db, $userId, $sessionId);
                if ($session === null) {
                    throw new RuntimeException('Sessao nao encontrada.');
                }
            }

            $durationMinutes = focus_elapsed_minutes_from_session($session);
            focus_close_session($db, $sessionId, true, null, $durationMinutes);

            task_mark_step_done($db, (int) $session['step_id']);
            if (!task_has_pending_steps($db, (int) $session['task_id'])) {
                task_set_status($db, $userId, (int) $session['task_id'], 'done');
            }

            gamification_on_session_completed($db, $userId);
            flash_set('success', 'Sessao concluida. XP aplicado.');
            redirect_to('/focus');
        }

        if ($route === '/focus/fail') {
            require_csrf_or_abort();

            $sessionId = (int) ($_POST['session_id'] ?? 0);
            $session = focus_find_open_session($db, $userId, $sessionId);
            if ($session === null) {
                throw new RuntimeException('Sessao nao encontrada.');
            }

            if (focus_session_is_paused($session)) {
                focus_resume_session($db, $session);
                $session = focus_find_open_session($db, $userId, $sessionId);
                if ($session === null) {
                    throw new RuntimeException('Sessao nao encontrada.');
                }
            }

            $durationMinutes = focus_elapsed_minutes_from_session($session);
            focus_close_session($db, $sessionId, false, 'user_quit', $durationMinutes);

            gamification_on_session_failed($db, $userId, $durationMinutes, (int) $config['cooldown_minutes']);
            flash_set('warning', 'Sessao abandonada. Penalidade aplicada.');
            redirect_to('/focus');
        }

        if ($route === '/focus/pause') {
            require_csrf_or_abort();

            $sessionId = (int) ($_POST['session_id'] ?? 0);
            $session = focus_find_open_session($db, $userId, $sessionId);
            if ($session === null) {
                throw new RuntimeException('Sessao nao encontrada.');
            }

            focus_pause_session($db, $sessionId);
            flash_set('warning', 'Sessao pausada. Tempo pausado esta sendo contabilizado.');
            redirect_to('/focus');
        }

        if ($route === '/focus/resume') {
            require_csrf_or_abort();

            $sessionId = (int) ($_POST['session_id'] ?? 0);
            $session = focus_find_open_session($db, $userId, $sessionId);
            if ($session === null) {
                throw new RuntimeException('Sessao nao encontrada.');
            }

            focus_resume_session($db, $session);
            flash_set('success', 'Sessao retomada.');
            redirect_to('/focus');
        }

        throw new RuntimeException('Rota de acao nao encontrada.');
    } catch (Throwable $error) {
        flash_set('danger', $error->getMessage());
        if (str_starts_with($route, '/focus')) {
            redirect_to('/focus');
        }
        redirect_to('/tasks');
    }
}

if ($route === '/dashboard' || $route === '/') {
    render_page('dashboard.php', [
        'title' => 'Painel',
        'activeRoute' => '/dashboard',
        'today' => dashboard_today($db, $userId),
        'week' => dashboard_week($db, $userId),
        'candidate' => task_pick_with_step($db, $userId),
    ]);
    exit;
}

if ($route === '/tasks') {
    $tasks = tasks_list($db, $userId);
    $selectedTask = null;
    $steps = [];

    $taskId = (int) ($_GET['task_id'] ?? 0);
    if ($taskId > 0) {
        $selectedTask = task_find($db, $userId, $taskId);
        if ($selectedTask !== null) {
            $steps = task_steps($db, $taskId);
        }
    }

    render_page('tasks.php', [
        'title' => 'Tarefas',
        'activeRoute' => '/tasks',
        'tasks' => $tasks,
        'selectedTask' => $selectedTask,
        'steps' => $steps,
    ]);
    exit;
}

if ($route === '/focus') {
    $activeSession = focus_active_session($db, $userId);
    $cooldownUntil = cooldown_until($db, $userId);
    $candidate = null;
    $taskStats = null;

    if ($activeSession === null && $cooldownUntil === null) {
        $candidate = task_pick_with_step($db, $userId);
    }

    $sessionMinutes = (int) $config['focus_minutes'];
    if ($activeSession !== null) {
        $currentSeconds = focus_elapsed_seconds($activeSession);
        $currentPausedSeconds = focus_current_pause_seconds($activeSession);
        $taskStats = focus_task_stats($db, $userId, (int) $activeSession['task_id'], $sessionMinutes, $currentSeconds, $currentPausedSeconds);
    } elseif ($candidate !== null) {
        $taskStats = focus_task_stats($db, $userId, (int) $candidate['task']['id'], $sessionMinutes, 0, 0);
    }

    render_page('focus.php', [
        'title' => 'Foco',
        'activeRoute' => '/focus',
        'activeSession' => $activeSession,
        'cooldownUntil' => $cooldownUntil,
        'candidate' => $candidate,
        'taskStats' => $taskStats,
        'progress' => gamification_snapshot($db, $userId),
        'autoStartSeconds' => (int) $config['auto_start_seconds'],
        'focusMinutes' => (int) $config['focus_minutes'],
        'pageScript' => 'assets/js/focus.js',
    ]);
    exit;
}

if ($route === '/progress') {
    render_page('progress.php', [
        'title' => 'Progresso',
        'activeRoute' => '/progress',
        'progress' => gamification_snapshot($db, $userId),
    ]);
    exit;
}

http_response_code(404);
echo 'Pagina nao encontrada';
