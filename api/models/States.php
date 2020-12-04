<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "plc_states".
 *
 * @property int $id
 * @property string $name
 * @property int $countryId
 * @property float|null $latitud
 * @property float|null $longitud
 * @property string|null $coords
 * @property string|null $extraAttributes
 * @property string|null $abrev
 * @property int|null $flag
 *
 * @property PlcCities[] $plcCities
 * @property PlcCountries $country
 */
class States extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plc_states';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'countryId'], 'required'],
            [['countryId', 'flag'], 'integer'],
            [['latitud', 'longitud'], 'number'],
            [['coords', 'extraAttributes'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['abrev'], 'string', 'max' => 3],
            [['countryId'], 'exist', 'skipOnError' => true, 'targetClass' => Countries::className(), 'targetAttribute' => ['countryId' => 'id']],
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
            'countryId' => 'Country ID',
            'latitud' => 'Latitud',
            'longitud' => 'Longitud',
            'coords' => 'Coords',
            'extraAttributes' => 'Extra Attributes',
            'abrev' => 'Abrev',
            'flag' => 'Flag',
        ];
    }

    /**
     * Gets query for [[PlcCities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlcCities()
    {
        return $this->hasMany(Cities::className(), ['stateId' => 'id']);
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
}
