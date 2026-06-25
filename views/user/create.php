<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Новый пользователь';
?>
<div class="card">
    <div class="card-header">Новый пользователь</div>
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'username')->textInput() ?>
        <?= $form->field($model, 'password_hash')->passwordInput()->label('Пароль') ?>
        <?= $form->field($model, 'role')->dropDownList(['admin' => 'Администратор', 'worker' => 'Кладовщик', 'viewer' => 'Наблюдатель']) ?>
        <?= Html::submitButton('Создать', ['class' => 'btn btn-success']) ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>