<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_business_category".
 *
 * @property int $id
 * @property int|null $businessCategoryId
 * @property string $name
 * @property string|null $imageUrl
 * @property string|null $description
 * @property int|null $createdAt
 * @property int|null $updatedAt
 * @property int|null $sort
 * @property int $status
 *
 * @property BusinessCategory $businessCategory
 * @property BusinessCategory[] $businessCategories
 */
class BusinessCategory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_business_category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['businessCategoryId', 'createdAt', 'updatedAt', 'sort', 'status'], 'integer'],
            [['name', 'status'], 'required'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 70],
            [['imageUrl'], 'string', 'max' => 150],
            [['businessCategoryId'], 'exist', 'skipOnError' => true, 'targetClass' => BusinessCategory::className(), 'targetAttribute' => ['businessCategoryId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'businessCategoryId' => 'Business Category ID',
            'name' => 'Name',
            'imageUrl' => 'Image Url',
            'description' => 'Description',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'sort' => 'Sort',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[BusinessCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessCategory()
    {
        return $this->hasOne(BusinessCategory::className(), ['id' => 'businessCategoryId']);
    }

    /**
     * Gets query for [[BusinessCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessCategories()
    {
        return $this->hasMany(BusinessCategory::className(), ['businessCategoryId' => 'id']);
    }
}
