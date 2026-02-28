<?php
declare(strict_types=1);

$reasonLabels = [
    'session_completed' => 'Sessao concluida',
    'session_failed' => 'Sessao abandonada',
];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Progresso</h1>
        <p class="text-secondary mb-0">Sua economia de XP e consistencia diaria.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Nivel</p>
                <p class="display-6 mb-0"><?= e($progress['level']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">XP total</p>
                <p class="display-6 mb-0"><?= e($progress['total_xp']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Sequencia atual</p>
                <p class="display-6 mb-0"><?= e($progress['current_streak']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Melhor sequencia</p>
                <p class="display-6 mb-0"><?= e($progress['best_streak']) ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Historico recente de XP</h2>
            <?php if ($progress['next_xp'] !== null): ?>
                <span class="text-secondary">Proximo nivel em <?= e($progress['next_xp']) ?> XP</span>
            <?php endif; ?>
        </div>

        <?php if (empty($progress['recent_xp'])): ?>
            <p class="text-secondary mb-0">Ainda nao ha eventos de XP.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Data</th>
                        <th>Motivo</th>
                        <th class="text-end">Valor</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($progress['recent_xp'] as $item): ?>
                        <tr>
                            <td><?= e($item['created_at']) ?></td>
                            <td><?= e($reasonLabels[$item['reason']] ?? $item['reason']) ?></td>
                            <td class="text-end <?= (int) $item['amount'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= (int) $item['amount'] >= 0 ? '+' : '' ?><?= e($item['amount']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
