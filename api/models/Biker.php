<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_biker".
 *
 * @property int $id
 * @property int $userId
 * @property int|null $status
 * @property float $lat
 * @property float $lng
 * @property string $timeIn
 * @property string|null $timeOut
 * @property string|null $obs
 * @property string|null $addressLast
 *
 * @property UsrUsers $user
 * @property InsOrder[] $insOrders
 */
class Biker extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_biker';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['userId', 'lat', 'lng', 'timeIn', 'cityId'], 'required'],
            [['userId', 'status', 'zoneId', 'cityId'], 'integer'],
            [['lat', 'lng'], 'number'],
            [['timeIn', 'timeOut'], 'date', 'format'=>'php:Y-m-d H:i:s'],
            [['obs', 'location'], 'string'],
            [['userId'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['userId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'userId' => 'User ID',
            'status' => 'Status',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'timeIn' => 'Time',
            'timeOut' => 'Time',
            'obs' => 'Obs',
            'zoneId' => 'Zona',
        	'cityId' => 'Ciudad',
        	'location'=>'location'
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'userId']);
    }
    
    public function getCity(){
    	return $this->hasOne(Cities::className(), ['id' => 'cityId']);
    }

    /**
     * Gets query for [[InsOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['bikerId' => 'id']);
    }
    
    public function extraFields() {
    	return ['city', 'user'];
    }
}
