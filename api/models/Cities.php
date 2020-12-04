<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "plc_cities".
 *
 * @property int $id
 * @property string $name
 * @property int $stateId
 * @property int $countryId
 * @property int $flag
 * @property float|null $latitud
 * @property float|null $longitud
 * @property string|null $coords
 * @property string|null $extraAttributes
 *
 * @property PlcCountries $country
 * @property PlcStates $state
 */
class Cities extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plc_cities';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'stateId', 'countryId'], 'required'],
            [['stateId', 'countryId', 'flag'], 'integer'],
            [['latitud', 'longitud'], 'number'],
            [['coords', 'extraAttributes'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['countryId'], 'exist', 'skipOnError' => true, 'targetClass' => Countries::className(), 'targetAttribute' => ['countryId' => 'id']],
            [['stateId'], 'exist', 'skipOnError' => true, 'targetClass' => States::className(), 'targetAttribute' => ['stateId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'stateId' => 'State ID',
            'countryId' => 'Country ID',
            'flag' => 'Flag',
            'latitud' => 'Latitud',
            'longitud' => 'Longitud',
            'coords' => 'Coords',
            'extraAttributes' => 'Extra Attributes',
        ];
    }

    /**
     * Gets query for [[Country]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Countries::className(), ['id' => 'countryId']);
    }

    /**
     * Gets query for [[State]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getState()
    {
        return $this->hasOne(States::className(), ['id' => 'stateId']);
    }
}
