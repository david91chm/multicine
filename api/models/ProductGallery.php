<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_product_galery".
 *
 * @property int $id
 * @property int $productId
 * @property int $fileId
 * @property int|null $sort
 *
 * @property InsProduct $product
 * @property InsFiles $file
 */
class ProductGallery extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_product_gallery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['productId', 'fileId'], 'required'],
            [['productId', 'fileId', 'sort'], 'integer'],
            [['productId'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['productId' => 'id']],
            [['fileId'], 'exist', 'skipOnError' => true, 'targetClass' => Files::className(), 'targetAttribute' => ['fileId' => 'id']],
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
            'fileId' => 'File ID',
            'sort' => 'Sort',
        ];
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

    /**
     * Gets query for [[File]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFile()
    {
        return $this->hasOne(Files::className(), ['id' => 'fileId']);
    }
}
