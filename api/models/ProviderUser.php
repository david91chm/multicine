<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_provider_user".
 *
 * @property int $id
 * @property int $providerId
 * @property int $userId
 *
 * @property InsProvider $provider
 * @property UsrUsers $user
 */
class ProviderUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_provider_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['providerId', 'userId'], 'required'],
            [['providerId', 'userId'], 'integer'],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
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
            'providerId' => 'Provider ID',
            'userId' => 'User ID',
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
