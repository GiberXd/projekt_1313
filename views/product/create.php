<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Новый товар';
?>
<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-2">
                <h4 class="mb-0 fw-bold"><i class="fas fa-box-open text-primary me-2"></i><?= $this->title ?></h4>
            </div>
            <div class="card-body">
                <?php $form = ActiveForm::begin([
                    'options' => ['class' => 'px-2']
                ]); ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'sku', [
                            'inputOptions' => ['class' => 'form-control form-control-lg rounded-3', 'placeholder' => 'Например: EL-001']
                        ])->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'name', [
                            'inputOptions' => ['class' => 'form-control form-control-lg rounded-3', 'placeholder' => 'Название товара']
                        ])->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'price', [
                            'inputOptions' => ['class' => 'form-control form-control-lg rounded-3', 'placeholder' => '0.00']
                        ])->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'unit', [
                            'inputOptions' => ['class' => 'form-control form-control-lg rounded-3', 'placeholder' => 'шт, кг, л']
                        ])->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <?= Html::submitButton('<i class="fas fa-save me-2"></i>Сохранить', ['class' => 'btn btn-primary btn-lg rounded-3 px-4']) ?>
                    <?= Html::a('<i class="fas fa-times me-2"></i>Отмена', ['index'], ['class' => 'btn btn-outline-secondary btn-lg rounded-3']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>