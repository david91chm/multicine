<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_carrier".
 *
 * @property int $id
 * @property string $drivingLicense
 * @property string $referenceData
 * @property int $transportVehicle
 * @property string $turn
 * @property string|null $commitment
 * @property string|null $doc
 * @property string|null $obs
 * @property int $userId
 *
 * @property UsrUsers $user
 */
class Carrier extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_carrier';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['drivingLicense', 'referenceData', 'transportVehicle', 'turn', 'userId'], 'required'],
            [['transportVehicle', 'userId'], 'integer'],
            [['commitment'], 'string'],
            [['drivingLicense'], 'string', 'max' => 20],
            [['referenceData'], 'string', 'max' => 100],
            [['turn'], 'string', 'max' => 15],
            [['doc', 'obs'], 'string', 'max' => 200],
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
            'drivingLicense' => 'Driving License',
            'referenceData' => 'Reference Data',
            'transportVehicle' => 'Transport Vehicle',
            'turn' => 'Turn',
            'commitment' => 'Commitment',
            'doc' => 'Doc',
            'obs' => 'Obs',
            'userId' => 'User ID',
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
}
