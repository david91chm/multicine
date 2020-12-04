<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_promo".
 *
 * @property int $id
 * @property string $namePromo
 * @property int $dsc
 * @property int|null $amountMin
 * @property string $startDate
 * @property string $toDate
 * @property int|null $active
 * @property int $providerId
 *
 * @property InsProductProvider[] $insProductProviders
 * @property InsProvider $provider
 */
class Promo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_promo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['namePromo', 'dsc', 'startDate', 'toDate', 'providerId'], 'required'],
            [['dsc', 'amountMin', 'active', 'providerId'], 'integer'],
            [['startDate', 'toDate'], 'safe'],
        	[['providerId'], 'inproveedor'],
            [['namePromo'], 'string', 'max' => 70],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
        ];
    }
    
    public function inproveedor($attr) {
    	$user = Yii::$app->user->identity;
    	$sql = "SELECT providerId FROM ins_provider_user WHERE userId=:userId";
    	$list = Yii::$app->db->createCommand($sql, [":userId"=>$user->id])->queryColumn();
    	if(!in_array($this["providerId"], $list))
    		$this->addError('providerId', 'Id de proveedor inválido');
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
            'providerId' => 'Provider ID',
        ];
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
