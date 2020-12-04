<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_discounts".
 *
 * @property int $id
 * @property string $namePromo
 * @property int $dsc
 * @property int|null $amountMin
 * @property string $startDate
 * @property string $toDate
 * @property int|null $active
 *
 * @property InsProviderProduct[] $insProviderProducts
 */
class Discounts extends \yii\db\ActiveRecord{
    /**
    * {@inheritdoc}
    */
    public static function tableName(){
        return 'ins_discounts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['namePromo', 'dsc', 'startDate', 'toDate'], 'required'],
            [['dsc', 'amountMin', 'active'], 'integer'],
            [['startDate', 'toDate'], 'safe'],
            [['namePromo'], 'string', 'max' => 70],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'namePromo' => 'Name Promo',
            'dsc' => 'Dsc',
            'amountMin' => 'Amount Min',
            'startDate' => 'Start Date',
            'toDate' => 'To Date',
            'active' => 'Active',
        ];
    }

    /**
     * Gets query for [[InsProviderProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsProviderProducts()
    {
        return $this->hasMany(ProviderProduct::className(), ['discountId' => 'id']);
    }
}
