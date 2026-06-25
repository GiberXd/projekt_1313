<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
$this->title = 'Расход товара';
?>
<div class="card">
    <div class="card-header">Расход товара</div>
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'product_id')->dropDownList(ArrayHelper::map($products, 'id', 'name'), ['prompt' => 'Выберите товар']) ?>
        <?= $form->field($model, 'quantity')->textInput(['type' => 'number', 'min' => 1]) ?>
        <div class="mt-3">
            <?= Html::submitButton('Оформить расход', ['class' => 'btn btn-warning']) ?>
            <?= Html::a('Отмена', ['site/index'], ['class' => 'btn btn-secondary']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>