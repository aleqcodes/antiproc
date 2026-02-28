<?php
declare(strict_types=1);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Centro de comando diario</h1>
        <p class="text-secondary mb-0">Uma missao por vez e consequencias visiveis.</p>
    </div>
    <a href="<?= e(route_url('/focus')) ?>" class="btn btn-primary">Ir para foco</a>
</div>

<?php if ($candidate !== null): ?>
    <div class="alert alert-primary mb-4">
        <div><strong>MIT atual:</strong> <?= e($candidate['task']['title']) ?></div>
        <div><strong>Proximo micro-passo:</strong> <?= e($candidate['step']['title']) ?></div>
    </div>
<?php else: ?>
    <div class="alert alert-info mb-4">
        Nenhuma tarefa pronta. Crie uma tarefa e pelo menos um micro-passo.
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Sessoes concluidas</p>
                <p class="display-6 mb-0"><?= e($today['completed_sessions']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Minutos focados</p>
                <p class="display-6 mb-0"><?= e($today['focused_minutes']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">Taxa de abandono</p>
                <p class="display-6 mb-0"><?= e($today['abandonment_rate']) ?>%</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card h-100">
            <div class="card-body">
                <p class="text-secondary mb-1">XP de hoje</p>
                <p class="display-6 mb-0"><?= e($today['xp_today']) ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card metric-card">
    <div class="card-body">
        <h2 class="h5 mb-3">Ultimos 7 dias</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th>Dia</th>
                    <th>Sessoes</th>
                    <th>Minutos focados</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($week as $row): ?>
                    <tr>
                        <td><?= e($row['day']) ?></td>
                        <td><?= e($row['completed_sessions']) ?></td>
                        <td><?= e($row['focused_minutes']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
