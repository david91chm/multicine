<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_product".
 *
 * @property int $id
 * @property int $categoryId
 * @property int|null $makerId
 * @property string $name
 * @property string|null $code
 * @property string $description
 * @property float $price
 * @property int $status
 * @property string $imageUrl
 * @property int|null $createdAt
 * @property int|null $updatedAt
 * @property int|null $sort
 * @property int|null $recipe
 * @property int|null $distinguish
 *
 * @property Cart[] $carts
 * @property Files[] $files
 * @property Maker $marker
 * @property Category $category
 * @property ProductAttribute[] $productAttributes
 * @property ProviderProduct[] $providerProducts
 */
class Product extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ins_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['categoryId', 'name', 'description', 'price', 'status', 'code', 'providerId'], 'required'],
            [['categoryId', 'makerId', 'status', 'createdAt', 'updatedAt', 'sort', 'recipe', 'distinguish'], 'integer'],
            [['description'], 'string'],
            [['price', 'providerId'], 'number'],
			[['createdAt'], 'default', 'value'=>date('U')],
			[['updatedAt'], 'default', 'value'=>date('U'), 'isEmpty'=>function(){ return true;}],
            [['name'], 'string', 'max' => 200],
            [['code'], 'string', 'max' => 15],
            [['imageUrl'], 'string', 'max' => 250],
            [['promoId'], 'inprovider'],
            [['imageUrl'], 'addimage'],
            [['makerId'], 'exist', 'skipOnError' => true, 'targetClass' => Maker::className(), 'targetAttribute' => ['makerId' => 'id']],
            [['promoId'], 'exist', 'skipOnError' => true, 'targetClass' => Promo::className(), 'targetAttribute' => ['promoId' => 'id']],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
            [['categoryId'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['categoryId' => 'id']],
        ];
    }
    
    public function inprovider($attr) {
    	$user = Yii::$app->user->identity;
    	$sql="SELECT pr.id FROM ins_provider_user pu INNER JOIN ins_promo pr ON pu.providerId=pr.providerId WHERE userId=:userId";
    	$list = Yii::$app->db->createCommand($sql, [":userId"=>$user->id])->queryColumn();
    	if(!in_array($this->promoId, $list))
    		$this->addError('promoId', 'Id de promo inválido');
    	//print_r($this->attributes); print "55"; exit();
    }
    
    public function addimage($attr) {
    	if($this->isNewRecord && $this->imageUrl=="")
    		$this->addError("imageUrl", "Imagen no puede estar vacío");
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'categoryId' => 'Category ID',
            'makerId' => 'Marker ID',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'price' => 'Price',
            'status' => 'Status',
            'imageUrl' => 'Image Url',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'sort' => 'Sort',
            'recipe' => 'Recipe',
            'distinguish' => 'Distinguish',
        	'providerId'=>'Provider'
        ];
    }
    
    public function fields() {
    	$fields=parent::fields();
    	$fields['points'] = function($model){
    		return $this->getAverage();
    	};
    	//unset($fields['id']);
    	return $fields;
    }
    
    public function extraFields(){
    	return ['attributesp', 'gallery', 'category', 'maker', 'provider', 'promo'];
    }

    /**
     * Gets query for [[InsCarts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarts()
    {
        return $this->hasMany(Cart::className(), ['productId' => 'id']);
    }

    /**
     * Gets query for [[InsFiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGallery()
    {
        return $this->hasMany(ProductGallery::className(), ['productId' => 'id'])
		->alias('pg')
        ->select('pg.*, f.fileUrl, f.fileLabel, f.fileName')
        //->from('ins_product_attribute pa')
        ->innerJoin('ins_files f', 'pg.fileId=f.id')
        ->orderBy(['pg.sort'=>SORT_ASC, 'pg.id'=>SORT_ASC])
        ->asArray()
        ->all();
    }

    /**
     * Gets query for [[Marker]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMaker(){
        return $this->hasOne(Maker::className(), ['id' => 'makerId']);
    }
	
    public function getProvider(){
        return $this->hasOne(Provider::className(), ['id' => 'providerId']);
    }

    public function getPromo(){
        return $this->hasOne(Promo::className(), ['id' => 'promoId']);
    }

    /**
    * Gets query for [[Category]].
    * @return \yii\db\ActiveQuery
    */
    public function getCategory(){
        return $this->hasOne(Category::className(), ['id' => 'categoryId']);
    }

    /**
    * Gets query for [[ProductAttributes]].
    * @return \yii\db\ActiveQuery
    */
    public function getAttributesp(){
        //return $this->hasMany(ProductAttribute::className(), ['productId' => 'id']);
        return $this->hasMany(ProductAttribute::classname(), ['productId' => 'id'])
        ->alias('pa')
        ->select('a.name, pa.id, pa.attributeId, pa.description, pa.sort')
        //->from('ins_product_attribute pa')
        ->innerJoin('ins_attributes a', 'a.id = pa.attributeId')
        ->asArray()
        ->all();
    }

    /**
     * Gets query for [[ProviderProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProviderProducts()
    {
        return $this->hasMany(ProviderProduct::className(), ['productId' => 'id']);
    }
    
    public function getAverage($id = null) {
    	if($id)
    		$this->id = $id;
    	$sql = "SELECT AVG(point) avgPoint FROM ins_product_points WHERE productId = :prodId";
    	$d = Yii::$app->db->createCommand($sql, [":prodId"=>$this->id])->queryScalar();
    	return $d;
    }
}