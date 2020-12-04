<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "usr_profile".
 *
 * @property int $id
 * @property string $profile
 * @property string $description
 * @property int|null $orden
 *
 * @property UsrPermission[] $usrPermissions
 */
class Profile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['profile', 'description'], 'required'],
            [['orden'], 'integer'],
            [['profile'], 'string', 'max' => 50],
            [['description'], 'string', 'max' => 150],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'profile' => 'Profile',
            'description' => 'Description',
            'orden' => 'Orden',
        ];
    }

    /**
     * Gets query for [[UsrPermissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermissions()
    {
        return $this->hasMany(Permission::className(), ['profileId' => 'id']);
    }
}
