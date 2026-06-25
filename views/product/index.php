<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Товары';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-box me-2"></i>Товары</h2>
    <?= Html::a('<i class="bi bi-plus-lg"></i> Добавить товар', ['create'], ['class' => 'btn btn-primary']) ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Артикул</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Остаток</th>
                    <th style="width: 120px;">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><span class="fw-mono"><?= Html::encode($product->sku) ?></span></td>
                    <td class="fw-medium"><?= Html::encode($product->name) ?></td>
                    <td><?= Yii::$app->formatter->asCurrency($product->price) ?></td>
                    <td>
                        <?php $qty = $product->stock->quantity ?? 0; ?>
                        <span class="badge <?= $qty > 10 ? 'bg-success' : 'bg-warning' ?> bg-opacity-10 text-dark px-3 py-2">
                            <?= $qty ?> <?= $product->unit ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <?= Html::a('<i class="bi bi-pencil"></i>', ['update', 'id' => $product->id], ['class' => 'btn btn-outline-secondary']) ?>
                            <?= Html::a('<i class="bi bi-trash"></i>', ['delete', 'id' => $product->id], [
                                'class' => 'btn btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Удалить товар?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>