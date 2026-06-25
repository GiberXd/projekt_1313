<?php
namespace app\models;

use yii\db\ActiveRecord;

class ActionLog extends ActiveRecord
{
    public static function tableName()
    {
        return 'action_log';
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}