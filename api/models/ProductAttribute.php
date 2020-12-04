<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_product_attribute".
 *
 * @property int $id
 * @property int $productId
 * @property int $attributeId
 * @property string $description
 * @property int|null $sort
 *
 * @property InsAttributes $attribute0
 * @property InsProduct $product
 */
class ProductAttribute extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_product_attribute';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['productId', 'attributeId', 'description'], 'required'],
            [['productId', 'attributeId', 'sort'], 'integer'],
            [['description'], 'string'],
            [['attributeId'], 'exist', 'skipOnError' => true, 'targetClass' => Attributes::className(), 'targetAttribute' => ['attributeId' => 'id']],
            [['productId'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['productId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'productId' => 'Product ID',
            'attributeId' => 'Attribute ID',
            'description' => 'Description',
            'sort' => 'Sort',
        ];
    }

    /**
     * Gets query for [[Attribute0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttributep()
    {
        return $this->hasOne(Attributes::className(), ['id' => 'attributeId']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'productId']);
    }
}
