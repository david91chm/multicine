<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_product_points".
 *
 * @property int $id
 * @property int $productId
 * @property int|null $userId
 * @property int $point
 * @property string|null $description
 * @property string|null $sessionId
 * @property string $dateIn
 *
 * @property InsProduct $product
 * @property UsrUsers $user
 */
class ProductPoints extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_product_points';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['productId', 'point', 'dateIn'], 'required'],
            [['productId', 'userId', 'point'], 'integer'],
            [['description'], 'string'],
            [['dateIn'], 'safe'],
            [['sessionId'], 'string', 'max' => 70],
            [['productId'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['productId' => 'id']],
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
            'productId' => 'Product ID',
            'userId' => 'User ID',
            'point' => 'Point',
            'description' => 'Description',
            'sessionId' => 'Session ID',
            'dateIn' => 'Date In',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'productId']);
    }
    
    public function getAverage($id = null) {
    	if ($id) {
    		$this->productId = $id;
    	}
    	$sql = "SELECT AVG(point) avgPoint FROM `ins_product_points` WHERE `productId`=:prodId";
    	$d = Yii::$app->db->createCommand($sql, [":prodId"=>$this->productId])->queryScalar();
    	return $d;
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
