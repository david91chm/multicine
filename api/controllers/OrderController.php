<?php

namespace api\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Order;
use api\models\Cart;
use yii\data\ActiveDataProvider;
use api\models\Product;
use yii\data\SqlDataProvider;

/**
 * Site controller
 */
class OrderController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Order';
	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items',
	];
	protected function verbs() {
		return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
            //'register' => ['POST','OPTIONS']
        ];
	}
	public function behaviors() {
		return [ 
			'authenticator' => [ 
				'class' => CompositeAuth::className (),
				'authMethods' => [ 
					HttpBasicAuth::className (),
					HttpBearerAuth::className (),
					QueryParamAuth::className ()
				]
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [ 
					[ 
						'allow' => true,
						'roles' => [ 
							'@'
						]
					]
				],

				'denyCallback' => function ($rule, $action) {
					throw new \yii\web\ForbiddenHttpException ( 'No tienes permiso para acceder a esta página' );
				}
			],
			'corsFilter' => [ 
				'class' => \yii\filters\Cors::className (),
				'cors' => [
					// restrict access to domains:
					'Origin' => self::allowedDomains(),
					'Access-Control-Request-Headers' => ['*'],
					'Access-Control-Request-Method' => [ 'POST' ],
					'Access-Control-Allow-Credentials' => true,
					'Access-Control-Max-Age' => 3600, // Cache (seconds)
					'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
					'Access-Control-Request-Headers' => [ '*' ],
					'Access-Control-Allow-Origin' => self::allowedDomains(),
					'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'Accept'],
				]
			]
		];
	}
	
	public static function allowedDomains() {
		return ['http://localhost', 'http://localhost:8080', 'https://insumed-delivery.web.app'];
	}
	
	public function actions() {
		$actions = parent::actions ();
		unset ( $actions ['index'] );
		unset ( $actions ['update'] );
		unset ( $actions ['create'] );
		unset ( $actions ['view']);
		return $actions;
	}
	
	/* SELECT c.* FROM ins_cart c INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id=p.providerId INNER JOIN ins_order o ON o.id=c.orderId WHERE p.providerId=4 GROUP BY c.orderId  */
	public function actionIndex() {
		$user = Yii::$app->user->identity;
		$q = Order::find()
		->alias('o');
		if($user->profileId==2){
			$q->andWhere(['userId'=>$user->id]); }
		else if($user->profileId == 3){
			$provUser = \api\models\ProviderUser::findOne(['userId'=>$user->id]);
			//print $user->profileId." +"; exit();
			$q->innerJoin('ins_cart c', 'o.id=c.orderId')
			->innerJoin('ins_product p', 'p.id=c.productId')
			->innerJoin('ins_provider pv', 'pv.id=p.providerId')
			->andWhere(['p.providerId'=>$provUser->providerId])
			->groupBy(['c.orderId']);
		}
		else if($user->profileId == 4){
			//$active = \api\models\Biker::find()->where("DATE(timeIns)=CURDATE()")->andWhere(["userId"=>$user->id])->one();
			$q->andWhere(["o.bikerId"=>$user->id]);
		}
		
		if(isset($_GET["dateIn"]) && isset($_GET["dateOut"])){
			/*$date = new \DateTime($_GET["dateIn"]." 00:00:00");
			$dateIn = $date->format("U");
			$date2 = $date->createFromFormat("Y-m-d H:i:s", $_GET["dateOut"]." 23:59:59");
			print $dateIn." ".$date2->format("U");
			exit();*/
			$q->andFilterWhere(['between', 'from_unixtime(createdAt)', $_GET["dateIn"]." 00:00:00", $_GET["dateOut"]." 23:59:59"]);
		}
		
		$q->orderBy(['createdAt'=>SORT_DESC, 'id'=>SORT_DESC]);
		//return $q->all();
		$q->select(['o.*']);
		$dataProvider = new ActiveDataProvider([
			'query'=>$q
		]);
		
		return $dataProvider;
	}
	
	public function actionView($id) {
		$model = \api\models\Order::findOne($id);
		$model->providerId = $model->getProviderId();
		//print $model->providerId;
		return $model;
	}
	
	public function actionDetail($id) {
		$user = Yii::$app->user->identity;
		$sql = "SELECT o.*, c.productId, p.providerId, pv.address addressProv, pv.cityId, pv.latitude lat, pv.longitude lng, subTotal(o.id) AS subTotal, qtyTotal(o.id) qty FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.status=1 AND o.id=:id) GROUP BY o.id";
		
		$model = Yii::$app->db->createCommand($sql, [":id"=>$id])->queryOne();
		$md = new \api\models\Biker();
		$active = $md->find()->where("DATE(timeIn)=CURDATE()")->andWhere(["userId"=>$model["userId"]])->one();
		if($active){
			$model["bikerPos"] = ["lat"=>$active->lat, "lng"=>$active->lng];
		}
		//print $model->providerId;
		return $model;
	}
	
	public function actionListOrder() {
		$user = Yii::$app->user->identity;
		if($user->profileId==4){
			$sql = "SELECT * FROM ins_biker WHERE userId=:userId AND DATE(timeIn)=CURDATE() AND status=1";
			$data = Yii::$app->db->createCommand($sql, [":userId"=>$user->id])->queryOne();
			if($data){
				$count = Yii::$app->db->createCommand('SELECT o.*, c.productId, p.providerId, pv.address, pv.cityId, pv.latitude, pv.longitude FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.status=0) AND (o.bikerId IS NULL) AND (o.cityId=:cityId) GROUP BY o.id',
					[':cityId' => $data["cityId"]])->queryScalar();
				
				$dataProvider = new SqlDataProvider([
					'sql' => 'SELECT o.*, c.productId, p.providerId, pv.address addressProv, pv.cityId, pv.latitude lat, pv.longitude lng, subTotal(o.id) AS subTotal, qtyTotal(o.id) qty FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.status=0) AND (o.bikerId IS NULL) AND (o.cityId=:cityId) GROUP BY o.id',
					'params' => [':cityId' => $data["cityId"]],
					'totalCount' => $count,
					/*'sort' => [
						'attributes' => [
							'age',
							'name' => [
								'asc' => ['first_name' => SORT_ASC, 'last_name' => SORT_ASC],
								'desc' => ['first_name' => SORT_DESC, 'last_name' => SORT_DESC],
								'default' => SORT_DESC,
								'label' => 'Name',
							],
						],
					],*/
					'pagination' => [
						'pageSize' => 20,
					],
				]);
				return $dataProvider;
			}
		}
	}
	
	public function actionListDelivery() {
		$user = Yii::$app->user->identity;
		if($user->profileId==4){
			$count = Yii::$app->db->createCommand('SELECT o.*, c.productId, p.providerId, pv.address, pv.cityId, pv.latitude, pv.longitude FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.status=1 AND o.bikerId=:userId) GROUP BY o.id',
				[':userId' => $user->id])->queryScalar();
				
				$dataProvider = new SqlDataProvider([
					'sql' => 'SELECT o.*, c.productId, p.providerId, pv.address addressProv, pv.cityId, pv.latitude lat, pv.longitude lng, subTotal(o.id) AS subTotal, qtyTotal(o.id) qty FROM ins_order o INNER JOIN ins_cart c ON c.orderId=o.id INNER JOIN ins_product p ON p.id=c.productId INNER JOIN ins_provider pv ON pv.id = p.providerId WHERE (o.status=1 AND o.bikerId=:userId) GROUP BY o.id',
					'params' => [':userId' => $user->id],
					'totalCount' => $count,
					/*'sort' => [
					 'attributes' => [
					 'age',
					 'name' => [
					 'asc' => ['first_name' => SORT_ASC, 'last_name' => SORT_ASC],
					 'desc' => ['first_name' => SORT_DESC, 'last_name' => SORT_DESC],
					 'default' => SORT_DESC,
					 'label' => 'Name',
					 ],
					 ],
					 ],*/
					'pagination' => [
						'pageSize' => 20,
					],
				]);
				return $dataProvider;
		}
	}
	
	public function actionCreate() {
		$user = Yii::$app->user->identity;
		$data = Yii::$app->request->post();
		//print_r($data); exit();
		$model = new Order();
		$model->userId = $user->id;
		$model->createdAt = date('U');
		$model->status = 0;
		$model->attributes = $data;
		$strItems = isset($data["items"])? $data["items"]:'{}';
		$items = json_decode($strItems, true);
		$location = json_decode($data["location"], true);
		$model->address = $location["Match_addr"];
		$model->items = is_array($items) && count($items)?count($items):0;
		$deliveryCosts = json_decode($data["deliveryCosts"], true);
		
		$sqlCity = "SELECT * FROM plc_cities WHERE name LIKE :cityName AND countryId = 27";
		$city = Yii::$app->db->createCommand($sqlCity, [":cityName"=>"%".$location["City"]."%"])->queryOne();
		//return $city;
		if($city){
			$model->cityId = $city["id"];
		}
		
		$newCartList = [];
		$provId = 0;
		foreach ($items as $item) {
			$sqlp = "SELECT providerId FROM ins_product WHERE id=:idp";
			$provId = Yii::$app->db->createCommand($sqlp, [":idp"=>$item["productId"]])->queryScalar();
			if(isset($newCartList[$provId])){
				$list = $newCartList[$provId];
				array_push($list, $item);
				$newCartList[$provId] = $list;
			}
			else{
				$newCartList[$provId] = [$item];
			}
			/*$cart = new Cart();
			$cart->attributes = $item;
			$cart->orderId = $model->id;
			$cart->validate();
			$cart = null;*/
		}
		
		/*print '<pre>';
		
		print $costKey;
		print_r($deliveryCosts);
		exit();*/
		//return $location;
		if($model->validate()){
			foreach ($newCartList as $key => $cartItems) {
				$model->id = null;
				$model->isNewRecord = true;
				$costKey = array_search($key, array_column($deliveryCosts, 'providerId'));
				$costData = $deliveryCosts[$costKey];
				$model->shippingCost = $costData["shippingCost"];
				if($model->save()){
					foreach ($cartItems as $item) {
						$cart = new Cart();
						$cart->attributes = $item;
						$cart->orderId = $model->id;
						$cart->save();
						$cart = null;
					}
					$model->bikers = $model->getBikers();
				}
			}
			$model->location = ["LongLabel"=>$model->address.", BO", "Match_addr"=>$model->address];
			return $model;
		}
		return $model;
	}
	
	public function actionUpdate($id) {
		$data = Yii::$app->request->post();
		$model = Order::findOne($id);
		$model->attributes = $data;
		if(isset($data["bikerId"])){
			$sql = "UPDATE ins_biker SET status=2 WHERE userId=:bikerId AND DATE(timeIn)=CURDATE()";
			$data = Yii::$app->db->createCommand($sql, [":bikerId"=>$model->bikerId])->execute();
		}
		if($model->save())
			return $model;
		return $model;
	}
	
	public function actionCartlist() {
		$strItems = isset($_POST["items"])? $_POST["items"]:'{}';
		$items = json_decode($strItems, true);
		//$items = 
		$prod = new Product();
		foreach ($items as $key=>$cart) {
			$pd = $prod->findOne($cart['productId']);
			$cart['nombre'] = $pd['name'];
			$cart['imageUrl'] = $pd['imageUrl'];
			$cart["description"] = $pd["description"];
			//print_r($pd['id']);
			$items[$key]=$cart;
		}
		return $items;
	}
	
	public function actionAddressList() {
		$user = Yii::$app->user->identity;
		//$sql = "SELECT o.cityId, o.address, o.latitude, o.longitude FROM ins_order o WHERE userId=:userId GROUP BY address";
		$sql = "SELECT o.id, o.cityId, o.address, o.latitude, o.longitude, c.name, c.stateId, c.countryId, o.nit, o.businessName, o.phone FROM ins_order o LEFT JOIN plc_cities c ON c.id=o.cityId WHERE userId=:userId GROUP BY address";
		$data = Yii::$app->db->createCommand($sql, [':userId'=>$user->id])->queryAll();
		$listData = [];
		foreach ($data as $item) {
			$item["location"] = ["LongLabel"=>$item["address"].", BO", "Match_addr"=>$item["address"]];
			array_push($listData, $item);
		}
		/*if(!$data){
			$sql = "SELECT p.city, p.address, null AS latitud, null AS longitud, c.name, c.stateId, c.countryId, p.docId, null AS businessName FROM usr_person p LEFT JOIN plc_cities c ON c.id=p.city WHERE userId = :userId";
			$data = Yii::$app->db->createCommand($sql, [':userId'=>$user->id])->queryAll();
		}*/
		return $listData;
	}
}