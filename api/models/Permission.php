<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "usr_permission".
 *
 * @property int $id
 * @property int $profileId
 * @property int $processId
 * @property int|null $sort
 *
 * @property UsrProfile $profile
 * @property UsrProcess $process
 */
class Permission extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_permission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['profileId', 'processId'], 'required'],
            [['profileId', 'processId', 'sort'], 'integer'],
            [['profileId'], 'exist', 'skipOnError' => true, 'targetClass' => Profile::className(), 'targetAttribute' => ['profileId' => 'id']],
            [['processId'], 'exist', 'skipOnError' => true, 'targetClass' => Process::className(), 'targetAttribute' => ['processId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'profileId' => 'Profile ID',
            'processId' => 'Process ID',
            'sort' => 'Sort',
        ];
    }

    /**
     * Gets query for [[Profile]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProfile()
    {
        return $this->hasOne(Profile::className(), ['id' => 'profileId']);
    }

    /**
     * Gets query for [[Process]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProcess()
    {
        return $this->hasOne(Process::className(), ['id' => 'processId']);
    }
}
