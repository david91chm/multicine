<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_payment".
 *
 * @property int $id
 * @property string $codepay
 * @property int $status
 * @property int $methodPay
 * @property string $attributesPay
 * @property float $amount
 * @property string $maneyType
 * @property string $gloss
 * @property int $orderId
 *
 * @property InsOrder $order
 */
class Payment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_payment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codepay', 'methodPay', 'attributesPay', 'amount', 'maneyType', 'gloss', 'orderId'], 'required'],
            [['status', 'methodPay', 'orderId'], 'integer'],
            [['attributesPay'], 'string'],
            [['amount'], 'number'],
            [['codepay'], 'string', 'max' => 40],
            [['maneyType'], 'string', 'max' => 3],
            [['gloss'], 'string', 'max' => 500],
            [['codepay'], 'unique'],
            [['orderId'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['orderId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'codepay' => 'Codepay',
            'status' => 'Status',
            'methodPay' => 'Method Pay',
            'attributesPay' => 'Attributes Pay',
            'amount' => 'Amount',
            'maneyType' => 'Maney Type',
            'gloss' => 'Gloss',
            'orderId' => 'Order ID',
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
}
