<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_cart".
 *
 * @property int $id
 * @property int $orderId Pedido
 * @property int $productId Producto
 * @property int $qty Cantidad
 * @property float $price Precio
 * @property float|null $dsc Orden
 * @property int|null $status
 *
 * @property InsOrder $order
 * @property InsProduct $product
 */
class Cart extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_cart';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['orderId', 'productId', 'qty', 'price'], 'required'],
            [['orderId', 'productId', 'qty', 'status'], 'integer'],
            [['price', 'dsc'], 'number'],
            [['orderId'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['orderId' => 'id']],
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
            'orderId' => 'Order ID',
            'productId' => 'Product ID',
            'qty' => 'Qty',
            'price' => 'Price',
            'dsc' => 'Dsc',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::className(), ['id' => 'orderId']);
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
