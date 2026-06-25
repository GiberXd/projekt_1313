<?php
namespace app\models;
use yii\db\ActiveRecord;
class Stock extends ActiveRecord
{
    public static function tableName() { return 'stock'; }
    public function getProduct() { return $this->hasOne(Product::class, ['id' => 'product_id']); }
}