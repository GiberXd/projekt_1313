<?php
use yii\helpers\Html;
$this->title = 'Пользователи';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Пользователи</h1>
    <?= Html::a('<i class="fas fa-plus"></i> Добавить', ['create'], ['class' => 'btn btn-primary']) ?>
</div>

<div class="card">
    <table class="table mb-0">
        <thead><tr><th>ID</th><th>Логин</th><th>Роль</th><th>Дата создания</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user->id ?></td>
                <td><?= Html::encode($user->username) ?></td>
                <td><?= $user->role ?></td>
                <td><?= Yii::$app->formatter->asDate($user->created_at) ?></td>
                <td>
                    <?php if ($user->id != Yii::$app->user->id): ?>
                    <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $user->id], [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'data' => ['confirm' => 'Удалить пользователя?', 'method' => 'post'],
                    ]) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>