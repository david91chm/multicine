<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_provider_product".
 *
 * @property int $id
 * @property int $providerId
 * @property int $productId
 * @property int|null $discountId
 *
 * @property InsDiscounts $discount
 * @property InsProduct $product
 * @property InsProvider $provider
 */
class ProviderProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_product_provider';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['providerId', 'productId'], 'required'],
            [['providerId', 'productId', 'discountId'], 'integer'],
            [['discountId'], 'exist', 'skipOnError' => true, 'targetClass' => Discounts::className(), 'targetAttribute' => ['discountId' => 'id']],
            [['productId'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['productId' => 'id']],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'providerId' => 'Provider ID',
            'productId' => 'Product ID',
            'discountId' => 'Discount ID',
        ];
    }

    /**
     * Gets query for [[Discount]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDiscount()
    {
        return $this->hasOne(Discounts::className(), ['id' => 'discountId']);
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
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'providerId']);
    }
}
