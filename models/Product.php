<?php
namespace app\models;

use yii\db\ActiveRecord;

class Product extends ActiveRecord
{
    public static function tableName()
    {
        return 'product';
    }

    public function rules()
    {
        return [
            [['sku', 'name'], 'required'],
            ['sku', 'unique'],
            ['price', 'number'],
            ['unit', 'string', 'max' => 10],
            [['sku', 'name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'sku' => 'Артикул',
            'name' => 'Название',
            'price' => 'Цена',
            'unit' => 'Ед. изм.',
        ];
    }

    public function getStock()
    {
        return $this->hasOne(Stock::class, ['product_id' => 'id']);
    }
}