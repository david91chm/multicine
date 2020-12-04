<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_has_comission".
 *
 * @property int $id
 * @property int $comissionId
 * @property int $providderId
 *
 * @property InsProvider $providder
 * @property InsCommission $comission
 */
class HasComission extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_has_comission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comissionId', 'providderId'], 'required'],
            [['comissionId', 'providderId'], 'integer'],
            [['providderId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providderId' => 'id']],
            [['comissionId'], 'exist', 'skipOnError' => true, 'targetClass' => Commission::className(), 'targetAttribute' => ['comissionId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'comissionId' => 'Comission ID',
            'providderId' => 'Providder ID',
        ];
    }

    /**
     * Gets query for [[Providder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvidder()
    {
        return $this->hasOne(Provider::className(), ['id' => 'providderId']);
    }

    /**
     * Gets query for [[Comission]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComission()
    {
        return $this->hasOne(Commission::className(), ['id' => 'comissionId']);
    }
}
