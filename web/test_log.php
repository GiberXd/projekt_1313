<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';
new yii\web\Application($config);

$log = new app\models\ActionLog();
$log->user_id = 1;
$log->action = 'test';
$log->entity_type = 'test';
$log->entity_id = 1;
$log->created_at = date('Y-m-d H:i:s');

if ($log->save()) {
    echo "✅ ЛОГ СОХРАНЁН! ID: " . $log->id;
} else {
    echo "❌ ОШИБКА: ";
    print_r($log->errors);
}
