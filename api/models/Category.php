<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_category".
 *
 * @property int $id
 * @property int|null $categoryId
 * @property string $name
 * @property string|null $imageUrl
 * @property string|null $description
 * @property int|null $createdAt
 * @property int|null $updatedAt
 * @property int|null $sort
 * @property int $status
 *
 * @property Category $category
 * @property Category[] $categories
 * @property InsProduct[] $insProducts
 */
class Category extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['categoryId', 'createdAt', 'updatedAt', 'sort', 'status'], 'number'],
            [['name', 'status'], 'required'],
            [['description'], 'string'],
			[['createdAt'], 'default', 'value'=>date('U')],
			[['updatedAt'], 'default', 'value'=>date('U'), 'isEmpty'=>function(){ return true;}],
            [['name'], 'string', 'max' => 70],
            [['imageUrl'], 'string', 'max' => 150],
            [['categoryId'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['categoryId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'categoryId' => 'Category ID',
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
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory(){
        return $this->hasOne(Category::className(), ['id' => 'categoryId']);
    }

    /**
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::className(), ['categoryId' => 'id']);
    }

    /**
     * Gets query for [[InsProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsProducts()
    {
        return $this->hasMany(Product::className(), ['categoryId' => 'id']);
    }
}
