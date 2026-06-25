<?php
namespace app\models;

use yii\db\ActiveRecord;

class Outgoing extends ActiveRecord
{
    public static function tableName()
    {
        return 'outgoing';
    }

    public function rules()
    {
        return [
            [['product_id', 'quantity', 'user_id', 'created_at'], 'required'],
            [['product_id', 'user_id'], 'integer'],
            [['quantity'], 'number'],
            [['created_at'], 'safe'],
        ];
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}