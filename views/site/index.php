<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Дашборд';
$user = Yii::$app->user->identity;

// Отключаем кэш
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Добрый день, <?= Html::encode($user->getDisplayName()) ?>!</h2>
        <p class="text-muted"><?= date('d.m.Y') ?> · Сводка по складу</p>
    </div>
    <div class="d-flex gap-2 mt-2 mt-sm-0">
        <?php if ($user->isWorker()): ?>
        <a href="<?= Url::to(['incoming/create']) ?>" class="btn btn-success">
            <i class="bi bi-arrow-down-circle"></i> Приход
        </a>
        <a href="<?= Url::to(['outgoing/create']) ?>" class="btn btn-warning">
            <i class="bi bi-arrow-up-circle"></i> Расход
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Статистика -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-box fs-3 text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Всего товаров</h6>
                        <h3 class="fw-bold mb-0"><?= $totalProducts ?? 0 ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-arrow-down-circle fs-3 text-info"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Приходов сегодня</h6>
                        <h3 class="fw-bold mb-0"><?= count($recentIncoming ?? []) ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-arrow-up-circle fs-3 text-warning"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Расходов сегодня</h6>
                        <h3 class="fw-bold mb-0"><?= count($recentOutgoing ?? []) ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Последние движения -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Последние движения</h5>
                <a href="<?= Url::to(['log/index']) ?>" class="text-decoration-none small">Весь журнал →</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Тип</th>
                            <th>Кол-во</th>
                            <th>Время</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $movements = [];
                        foreach ($recentIncoming ?? [] as $inc) {
                            $movements[] = [
                                'product' => $inc->product->name ?? '—',
                                'type' => 'in',
                                'quantity' => $inc->quantity,
                                'time' => $inc->created_at,
                            ];
                        }
                        foreach ($recentOutgoing ?? [] as $out) {
                            $movements[] = [
                                'product' => $out->product->name ?? '—',
                                'type' => 'out',
                                'quantity' => $out->quantity,
                                'time' => $out->created_at,
                            ];
                        }
                        usort($movements, fn($a, $b) => strtotime($b['time'] ?? '') - strtotime($a['time'] ?? ''));
                        $movements = array_slice($movements, 0, 10);
                        ?>
                        <?php if (!empty($movements)): ?>
                            <?php foreach ($movements as $move): ?>
                            <tr>
                                <td class="fw-medium"><?= Html::encode($move['product']) ?></td>
                                <td>
                                    <?php if ($move['type'] === 'in'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="bi bi-arrow-down me-1"></i>Приход
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                            <i class="bi bi-arrow-up me-1"></i>Расход
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $move['quantity'] ?> шт.</td>
                                <td class="text-muted"><?= Yii::$app->formatter->asRelativeTime($move['time']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Нет операций</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>