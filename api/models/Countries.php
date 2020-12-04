<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "plc_countries".
 *
 * @property int $id
 * @property string $name
 * @property string|null $iso3
 * @property string|null $iso2
 * @property int|null $countryCode
 * @property string|null $phoneCode
 * @property string|null $capital
 * @property string|null $currency
 * @property int $flag
 * @property float|null $latitud
 * @property float|null $longitud
 * @property string|null $coords
 * @property string|null $extraAttributes
 *
 * @property PlcCities[] $plcCities
 * @property PlcStates[] $plcStates
 */
class Countries extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plc_countries';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['countryCode', 'flag'], 'integer'],
            [['latitud', 'longitud'], 'number'],
            [['coords', 'extraAttributes'], 'string'],
            [['name', 'capital'], 'string', 'max' => 100],
            [['iso3'], 'string', 'max' => 3],
            [['iso2'], 'string', 'max' => 2],
            [['phoneCode'], 'string', 'max' => 20],
            [['currency'], 'string', 'max' => 15],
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
            'iso3' => 'Iso3',
            'iso2' => 'Iso2',
            'countryCode' => 'Country Code',
            'phoneCode' => 'Phone Code',
            'capital' => 'Capital',
            'currency' => 'Currency',
            'flag' => 'Flag',
            'latitud' => 'Latitud',
            'longitud' => 'Longitud',
            'coords' => 'Coords',
            'extraAttributes' => 'Extra Attributes',
        ];
    }

    /**
     * Gets query for [[PlcCities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlcCities()
    {
        return $this->hasMany(Cities::className(), ['countryId' => 'id']);
    }

    /**
     * Gets query for [[PlcStates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlcStates()
    {
        return $this->hasMany(States::className(), ['countryId' => 'id']);
    }
}
