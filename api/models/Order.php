<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_order".
 *
 * @property int $id
 * @property int|null $orderId
 * @property int $userId
 * @property int $status
 * @property int|null $cityId
 * @property string $address
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int|null $code
 * @property int|null $nit
 * @property string|null $businessName
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deliveryDate
 * @property int|null $sort
 *
 * @property Cart[] $carts
 * @property Users $user
 * @property Countries $city
 * @property Payment[] $insPayments
 * @property array $items
 */
class Order extends \yii\db\ActiveRecord{
    /**
     * {@inheritdoc}
     */
	public $items, $bikers, $location;
	public $subtotal, $providerId, $qty;
    public static function tableName(){
        return 'ins_order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['orderId', 'userId', 'status', 'cityId', 'code', 'nit', 'sort', 'bikerId', 'qty', 'providerId'], 'integer'],
            [['userId', 'address', 'createdAt', 'cityId'], 'required'],
            [['address', 'phone'], 'string'],
        	[['shippingCost', 'providerId'], 'number'],
			[['createdAt'], 'default', 'value'=>date('U')],
			[['updatedAt'], 'default', 'value'=>date('U'), 'isEmpty'=>function(){ return true;}],
            [['latitude', 'longitude'], 'number'],
            [['createdAt', 'updatedAt', 'deliveryDate', 'subtotal', 'shippingCost'], 'safe'],
            [['businessName'], 'string', 'max' => 70],
            [['code'], 'unique'],
        	//[['items'], 'number', 'min'=>1, 'message'=>'El carrito está vacío o hubo error al enviar datos'],
        	[['items'], 'itemCart'],
        	[['userId'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['userId' => 'id']],
            [['cityId'], 'exist', 'skipOnError' => true, 'targetClass' => Cities::className(), 'targetAttribute' => ['cityId' => 'id']],
        ];
    }
	
    public function itemCart($attr) {
    	//print "c"; exit();
    	if($this->items<=0){
    		$this->addError($attr, 'El carrito está vacío o hubo error al enviar datos');
    	}
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'orderId' => 'Order ID',
            'userId' => 'User ID',
            'status' => 'Status',
            'cityId' => 'City ID',
            'address' => 'Address',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'code' => 'Code',
            'nit' => 'Nit',
            'businessName' => 'Business Name',
        	'phone'=>'Teléfono',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deliveryDate' => 'Delivery Date',
            'sort' => 'Sort',
        	'providerId'=>'Provider'
        ];
    }
    
    public function fields()
    {
    	$fields=parent::fields();
    	$fields['subtotal'] = function($model){
    		return $this->getSubTotal();
    	};
    	$fields['providerId'] = function($model){
    		return (int) $this->getProviderId();
    	};
    	//unset($fields['id']);
    	return $fields;
    }

    public function extraFields() {
    	return ['carts', 'city', 'bikers', 'user', 'providerId'];
    }
    
    /**
     * Gets query for [[InsCarts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarts(){
    	// SELECT c.* FROM ins_cart c INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id=p.providerId WHERE p.providerId=4 AND c.orderId = 15
    	$user = Yii::$app->user->identity;
    	
        $query = $this->hasMany(Cart::className(), ['orderId' => 'id'])
        ->alias('c')
        ->select('c.*, p.name, p.code, p.imageUrl')
        //->from('ins_product_attribute pa')
        ->innerJoin('ins_product p', 'p.id=c.productId');
        if($user->profileId == 3){
        	$provUser = \api\models\ProviderUser::findOne(['userId'=>$user->id]);
        	//print $user->profileId." +"; exit();
        	$query->innerJoin('ins_provider pv', 'pv.id=p.providerId')
        	->andWhere(['p.providerId'=>$provUser->providerId]);
        }
        
        $query->asArray()
        ->all();
        return $query;
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser(){
        return $this->hasOne(Users::className(), ['id' => 'userId'])->innerJoin("usr_person", "usr_person.userId=usr_person.id")->select("usr_person.*")->asArray();
    }

    /**
     * Gets query for [[City]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(Cities::className(), ['id' => 'cityId']);
    }

    /**
     * Gets query for [[InsPayments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayments(){
        return $this->hasMany(Payment::className(), ['orderId' => 'id']);
    }
    
    public function getSubTotal($id = null) {
    	$sql = 'SELECT subTotal(:ido)';
    	$subtotal = Yii::$app->db->createCommand($sql, [':ido'=>$this->id])->queryScalar();
    	return (float) $subtotal;
    }
    
    public function getBikers() {
    	$sql = "SELECT * FROM ins_biker WHERE `cityId`=:cityId AND DATE(timeIn)=CURDATE() AND status=1";
    	$data = Yii::$app->db->createCommand($sql, [":cityId"=>$this->cityId])->queryAll();
    	return $data;
    }
    
    public function getProviderId($id = null) {
    	if($id)
    		$this->id = $id;
    	$sql = "SELECT p.providerId FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.id=:id) GROUP BY o.id";
    	$data = Yii::$app->db->createCommand($sql, [":id"=>$this->id])->queryScalar();
    	return $data;
    }
}
