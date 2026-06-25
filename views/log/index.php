<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Журнал действий';
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Журнал действий</h2>
    <a href="<?= Url::to(['site/index']) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Время</th>
                    <th>Пользователь</th>
                    <th>Действие</th>
                    <th>Объект</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= Yii::$app->formatter->asDatetime($log->created_at, 'php:d.m.Y H:i') ?></td>
                        <td><?= Html::encode($log->user->username ?? 'Система') ?></td>
                        <td>
                            <?php
                            $badgeClass = 'bg-secondary';
                            $icon = 'bi-circle';
                            if ($log->action == 'incoming') {
                                $badgeClass = 'bg-success';
                                $icon = 'bi-arrow-down-circle';
                            } elseif ($log->action == 'outgoing') {
                                $badgeClass = 'bg-warning';
                                $icon = 'bi-arrow-up-circle';
                            }
                            ?>
                            <span class="badge <?= $badgeClass ?> bg-opacity-10 text-<?= str_replace('bg-', '', $badgeClass) ?> px-3 py-2">
                                <i class="bi <?= $icon ?> me-1"></i>
                                <?= Html::encode($log->action) ?>
                            </span>
                        </td>
                        <td><?= Html::encode($log->entity_type) ?></td>
                        <td><code>#<?= $log->entity_id ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            Журнал пуст
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>