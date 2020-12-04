<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_commission".
 *
 * @property int $id
 * @property string $name
 * @property int $percent
 * @property int|null $sort
 *
 * @property InsHasComission[] $insHasComissions
 */
class Commission extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_commission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'percent'], 'required'],
            [['percent', 'sort'], 'integer'],
            [['name'], 'string', 'max' => 100],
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
            'percent' => 'Percent',
            'sort' => 'Sort',
        ];
    }

    /**
     * Gets query for [[InsHasComissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsHasComissions()
    {
        return $this->hasMany(HasComission::className(), ['comissionId' => 'id']);
    }
}
