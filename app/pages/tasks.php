<?php
declare(strict_types=1);

$priorityOptions = [
    1 => ['label' => 'P1 - Urgente', 'form_label' => '1 - Urgente', 'badge' => 'priority-p1'],
    2 => ['label' => 'P2 - Alta', 'form_label' => '2 - Alta', 'badge' => 'priority-p2'],
    3 => ['label' => 'P3 - Baixa', 'form_label' => '3 - Baixa', 'badge' => 'priority-p3'],
    4 => ['label' => 'P4 - Backlog', 'form_label' => '4 - Backlog', 'badge' => 'priority-p4'],
    5 => ['label' => 'P5 - Opcional', 'form_label' => '5 - Opcional', 'badge' => 'priority-p5'],
];

$energyOptions = [
    'low' => ['label' => 'Low', 'form_label' => 'Baixa', 'badge' => 'energy-low'],
    'medium' => ['label' => 'Medium', 'form_label' => 'Media', 'badge' => 'energy-medium'],
    'high' => ['label' => 'High', 'form_label' => 'Alta', 'badge' => 'energy-high'],
];

$statusOptions = [
    'backlog' => 'fila',
    'active' => 'ativa',
    'done' => 'concluida',
];

$totalTasks = count($tasks);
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

    .tasks-page {
        margin-top: 0;
    }

    .tasks-top-row {
        flex: 0 0 auto;
    }

    .tasks-table-card {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .tasks-table-card > .card-body {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .tasks-table-wrap {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
    }

    .tasks-page .tasks-title {
        font-size: clamp(2rem, 3vw, 3rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .tasks-page .tasks-subtitle {
        font-size: 0.96rem;
        color: #5c6f8f;
    }

    .tasks-page .task-ui-card {
        border: 1px solid #d9e2ef;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .tasks-page .task-ui-card > .card-body {
        padding: 1rem 1.1rem;
    }

    .tasks-page .section-title {
        font-size: clamp(1.7rem, 2.1vw, 2.2rem);
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.2rem;
    }

    .tasks-page .card-title-main {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.7rem;
    }

    .tasks-page .form-label {
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e2b44;
        margin-bottom: 0.28rem;
    }

    .tasks-page .form-control,
    .tasks-page .form-select {
        border-color: #c9d5e8;
        border-radius: 11px;
        min-height: 40px;
        font-size: 0.92rem;
        color: #24344f;
        background-color: #ffffff;
    }

    .tasks-page .form-control::placeholder {
        color: #8d9eb8;
    }

    .tasks-page .form-control:focus,
    .tasks-page .form-select:focus {
        border-color: #6b8cff;
        box-shadow: 0 0 0 0.2rem rgba(59, 106, 255, 0.15);
    }

    .tasks-page .create-btn {
        border-radius: 10px;
        padding: 0.5rem 1.2rem;
        font-weight: 600;
        font-size: 0.95rem;
        letter-spacing: 0.01em;
    }

    .tasks-page .steps-empty {
        min-height: 190px;
        display: grid;
        place-items: center;
        text-align: center;
        color: #5f7394;
        font-size: 0.92rem;
    }

    .tasks-page .steps-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #eef3fb;
        color: #8092af;
        display: inline-grid;
        place-items: center;
        margin-bottom: 0.6rem;
    }

    .tasks-page .steps-empty-icon svg {
        width: 24px;
        height: 24px;
    }

    .tasks-page .steps-selected-title {
        color: #1d2b46;
        font-weight: 600;
        margin-bottom: 0.6rem;
        font-size: 0.95rem;
    }

    .tasks-page .steps-list {
        margin-top: 0.5rem;
        margin-bottom: 0;
        padding-left: 1.2rem;
        max-height: 180px;
        overflow: auto;
    }

    .tasks-page .steps-list li {
        font-size: 0.9rem;
        color: #2a3c58;
        margin-bottom: 0.45rem;
    }

    .tasks-page .tasks-table {
        font-size: 0.9rem;
    }

    .tasks-page .tasks-table thead th {
        border-bottom: 1px solid #dde5f2;
        background: #f5f8fc;
        color: #344764;
        font-weight: 600;
        padding-top: 0.56rem;
        padding-bottom: 0.56rem;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .tasks-page .tasks-table tbody td {
        color: #24344f;
        padding-top: 0.45rem;
        padding-bottom: 0.45rem;
        border-bottom: 1px solid #ecf1f8;
    }

    .tasks-page .task-title {
        font-weight: 700;
        color: #15243f;
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tasks-page .next-step {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #526a8e;
    }

    .tasks-page .data-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 0.16rem 0.58rem;
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .tasks-page .priority-p1 { background: #fde7e8; color: #b73a3d; }
    .tasks-page .priority-p2 { background: #fdeedb; color: #ad6324; }
    .tasks-page .priority-p3 { background: #e7efff; color: #395fb5; }
    .tasks-page .priority-p4 { background: #edf2f8; color: #4f607d; }
    .tasks-page .priority-p5 { background: #f1f2f6; color: #677287; }

    .tasks-page .energy-low { background: #eaf1ff; color: #3150a1; }
    .tasks-page .energy-medium { background: #fceabf; color: #976418; }
    .tasks-page .energy-high { background: #fbe5cf; color: #9a4f1a; }

    .tasks-page .status-select {
        min-height: 34px;
        font-size: 0.82rem;
        border-radius: 8px;
        width: 96px;
    }

    .tasks-page .table-btn {
        border-radius: 8px;
        min-width: 62px;
        font-size: 0.78rem;
        padding-top: 0.28rem;
        padding-bottom: 0.28rem;
    }

    .tasks-page .table-footer {
        border-top: 1px solid #e8eef7;
        color: #6d7f99;
        font-size: 0.8rem;
        padding-top: 0.55rem;
    }

    .tasks-page .footer-note {
        border-top: 1px solid #d7e1ef;
        color: #7a8ead;
        font-size: 0.8rem;
        margin-top: 0.6rem;
        padding-top: 0.5rem;
        text-align: center;
    }

    @media (min-width: 1200px) {
        body {
            overflow: hidden;
        }

        main.container.py-4 {
            padding-top: 0.55rem !important;
            padding-bottom: 0.55rem !important;
        }

        .tasks-page {
            min-height: calc(100dvh - 92px);
            height: calc(100dvh - 92px);
            display: flex;
            flex-direction: column;
        }
    }

    @media (max-width: 1199px) {
        body {
            overflow-y: auto;
        }

        .tasks-page {
            min-height: 0;
            height: auto;
            display: block;
        }
    }

    @media (max-width: 991px) {
        .tasks-page .steps-empty {
            min-height: 280px;
        }

        .tasks-page .task-title,
        .tasks-page .next-step {
            max-width: 200px;
        }
    }
</style>

<div class="tasks-page">
    <div class="mb-2">
        <h1 class="section-title">Tarefas</h1>
        <p class="tasks-subtitle mb-0">Quebre o trabalho em acoes pequenas e executaveis.</p>
    </div>

    <div class="row g-3 mb-2 tasks-top-row">
        <div class="col-lg-8">
            <div class="card task-ui-card h-100">
                <div class="card-body">
                    <h2 class="card-title-main">Criar tarefa</h2>
                    <form method="post" action="<?= e(route_url('/tasks/create')) ?>" class="row g-3">
                        <?= csrf_input() ?>

                        <div class="col-12">
                            <label class="form-label">Titulo</label>
                            <input
                                type="text"
                                class="form-control"
                                name="title"
                                placeholder="O que precisa ser feito?"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Prioridade</label>
                            <select class="form-select" name="priority">
                                <?php foreach ($priorityOptions as $priorityValue => $priorityData): ?>
                                    <option value="<?= e((string) $priorityValue) ?>" <?= $priorityValue === 3 ? 'selected' : '' ?>>
                                        <?= e($priorityData['form_label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Estimativa (min)</label>
                            <input type="number" class="form-control" name="est_minutes" min="1" value="25" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Energia</label>
                            <select class="form-select" name="energy">
                                <?php foreach ($energyOptions as $energyValue => $energyData): ?>
                                    <option value="<?= e($energyValue) ?>" <?= $energyValue === 'medium' ? 'selected' : '' ?>>
                                        <?= e($energyData['form_label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Primeiro micro-passo</label>
                            <input
                                type="text"
                                class="form-control"
                                name="first_step"
                                placeholder="Ex: Abrir arquivo e escrever uma linha"
                            >
                        </div>

                        <div class="col-12 pt-1">
                            <button class="btn btn-primary create-btn" type="submit">Criar tarefa</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card task-ui-card h-100">
                <div class="card-body">
                    <h2 class="card-title-main mb-3">Passos da tarefa</h2>

                    <?php if ($selectedTask === null): ?>
                        <div class="steps-empty">
                            <div>
                                <span class="steps-empty-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 4.75H15V6H17.75C18.44 6 19 6.56 19 7.25V19.25C19 19.94 18.44 20.5 17.75 20.5H6.25C5.56 20.5 5 19.94 5 19.25V7.25C5 6.56 5.56 6 6.25 6H9V4.75Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M9.75 4.75C9.75 4.06 10.31 3.5 11 3.5H13C13.69 3.5 14.25 4.06 14.25 4.75V6H9.75V4.75Z" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </span>
                                <p class="mb-0">Selecione uma tarefa para gerenciar os micro-passos.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="steps-selected-title mb-2">Tarefa: <?= e($selectedTask['title']) ?></p>

                        <form method="post" action="<?= e(route_url('/tasks/step/add', ['task_id' => (int) $selectedTask['id']])) ?>" class="d-flex gap-2 mb-2">
                            <?= csrf_input() ?>
                            <input type="hidden" name="task_id" value="<?= e($selectedTask['id']) ?>">
                            <input type="text" class="form-control" name="step_title" placeholder="Passo pequeno e acionavel" required>
                            <button class="btn btn-outline-primary" type="submit">Adicionar</button>
                        </form>

                        <?php if (empty($steps)): ?>
                            <p class="text-secondary mb-0">Sem passos ainda.</p>
                        <?php else: ?>
                            <ol class="steps-list">
                                <?php foreach ($steps as $step): ?>
                                    <li class="<?= $step['done_at'] !== null ? 'text-decoration-line-through text-secondary' : '' ?>">
                                        <?= e($step['title']) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card task-ui-card tasks-table-card">
        <div class="card-body">
            <h2 class="card-title-main mb-2">Lista de tarefas</h2>

            <?php if (empty($tasks)): ?>
                <p class="text-secondary mb-0">Nenhuma tarefa ainda.</p>
            <?php else: ?>
                <div class="table-responsive tasks-table-wrap">
                    <table class="table align-middle tasks-table mb-0">
                        <thead>
                        <tr>
                            <th>Titulo</th>
                            <th>Prioridade</th>
                            <th>Est.</th>
                            <th>Energia</th>
                            <th>Proximo passo</th>
                            <th>Status</th>
                            <th class="text-end">Acoes</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <?php
                            $priorityValue = (int) $task['priority'];
                            $priorityData = $priorityOptions[$priorityValue] ?? $priorityOptions[5];

                            $energyValue = strtolower((string) $task['energy']);
                            $energyData = $energyOptions[$energyValue] ?? $energyOptions['medium'];
                            ?>
                            <tr>
                                <td>
                                    <div class="task-title" title="<?= e($task['title']) ?>"><?= e($task['title']) ?></div>
                                </td>
                                <td>
                                    <span class="data-pill <?= e($priorityData['badge']) ?>"><?= e($priorityData['label']) ?></span>
                                </td>
                                <td><?= e((string) $task['est_minutes']) ?>m</td>
                                <td>
                                    <span class="data-pill <?= e($energyData['badge']) ?>"><?= e($energyData['label']) ?></span>
                                </td>
                                <td>
                                    <div class="next-step" title="<?= e((string) ($task['next_step'] ?? 'Sem passo')) ?>">
                                        <?= e((string) ($task['next_step'] ?? 'Sem passo')) ?>
                                    </div>
                                </td>
                                <td>
                                    <form method="post" action="<?= e(route_url('/tasks/status')) ?>" class="d-flex gap-2 align-items-center">
                                        <?= csrf_input() ?>
                                        <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                                        <select class="form-select form-select-sm status-select" name="status">
                                            <?php foreach ($statusOptions as $statusValue => $statusLabel): ?>
                                                <option value="<?= e($statusValue) ?>" <?= $task['status'] === $statusValue ? 'selected' : '' ?>>
                                                    <?= e($statusLabel) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline-secondary btn-sm table-btn" type="submit">Salvar</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(route_url('/tasks', ['task_id' => (int) $task['id']])) ?>" class="btn btn-outline-primary btn-sm table-btn">Passos</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer d-flex justify-content-between align-items-center mt-2">
                    <span>Exibindo <?= e((string) $totalTasks) ?> tarefas de <?= e((string) $totalTasks) ?> totais</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Anterior</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Proximo</button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-note">&copy; 2023 FocusOS Productivity System. Keep focused.</div>
</div>
