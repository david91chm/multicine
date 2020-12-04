<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "usr_process".
 *
 * @property int $id
 * @property int|null $processId
 * @property string|null $module
 * @property string $route
 * @property string|null $description
 * @property int $public
 *
 * @property UsrPermission[] $usrPermissions
 */
class Process extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_process';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['processId', 'public'], 'integer'],
            [['route', 'public'], 'required'],
            [['module'], 'string', 'max' => 30],
            [['route', 'description'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'processId' => 'Process ID',
            'module' => 'Module',
            'route' => 'Route',
            'description' => 'Description',
            'public' => 'Public',
        ];
    }

    /**
     * Gets query for [[UsrPermissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsrPermissions()
    {
        return $this->hasMany(Permission::className(), ['processId' => 'id']);
    }
}
