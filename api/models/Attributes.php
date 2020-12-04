<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_attributes".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int|null $attributeId
 * @property int|null $sort
 *
 * @property Attributes $attribute0
 * @property Attributes[] $attributes0
 * @property InsProductAttribute[] $insProductAttributes
 */
class Attributes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_attributes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['attributeId', 'sort'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 150],
            [['attributeId'], 'exist', 'skipOnError' => true, 'targetClass' => Attributes::className(), 'targetAttribute' => ['attributeId' => 'id']],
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
            'description' => 'Description',
            'attributeId' => 'Attribute ID',
            'sort' => 'Sort',
        ];
    }

    /**
     * Gets query for [[Attribute0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttribute1()
    {
        return $this->hasOne(Attributes::className(), ['id' => 'attributeId']);
    }

    /**
     * Gets query for [[Attributes0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttributes1()
    {
        return $this->hasMany(Attributes::className(), ['attributeId' => 'id']);
    }

    /**
     * Gets query for [[InsProductAttributes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsProductAttributes()
    {
        return $this->hasMany(ProductAttribute::className(), ['attributeId' => 'id']);
    }
}
