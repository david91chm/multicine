<?php

namespace api\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Promo;
use yii\data\ActiveDataProvider;

/**
 * Site controller
 */
class BikerController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Biker';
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
		return ['http://localhost', 'http://localhost:8080', 'https://insumed-delivery.web.app/'];
	}
	
	public function actions() {
		$actions = parent::actions ();
		unset($actions["index"]);
		unset ( $actions ['update'] );
		unset ( $actions ['create'] );
		return $actions;
	}
	
	public function actionIndex($status=null, $cityId = null) {
		//print "4";
		//$user = Yii::$app->user->identity;
		$query = \api\models\Biker::find();
		$query->where("DATE(timeIn)=CURDATE()");
		if($status)
			$query->andWhere(["status"=>$status]);
		if($cityId)
			$query->andWhere(["cityId"=>$cityId]);
		$dataProvider = new ActiveDataProvider([
			'query'=>$query
		]);
		return $dataProvider;
	}
	
	public function actionStatus() {
		//print "4";
		$user = Yii::$app->user->identity;
		$model = new \api\models\Biker();
		$active = $model->find()->where("DATE(timeIn)=CURDATE()")->andWhere(["userId"=>$user->id])->one();
		return $active;
	}
	
	public function actionCreate() {
		//print "4";
		$user = Yii::$app->user->identity;
		$data = Yii::$app->request->post();
		$model = new \api\models\Biker();
		$model->status = 1;
		$active = $model->find()->where("DATE(timeIn)=CURDATE()")->andWhere(["userId"=>$user->id])->one();
		$model->timeIn = date("Y-m-d H:i:s");
		$model->userId = $user->id;
		if($active){
			$model = $active;
		}
		$model->attributes = $data;
		//print $data["status"];
		$model->status = isset($data["status"])?$data["status"]:$model->status;
		
		if(isset($data["location"])){
		$location = json_decode($data["location"], true);
		$sqlCity = "SELECT * FROM plc_cities WHERE name LIKE :cityName AND countryId = 27";
		$city = Yii::$app->db->createCommand($sqlCity, [":cityName"=>"%".$location["City"]."%"])->queryOne();
		$model->location = $location["Match_addr"];
		//return $model->location;
		if($city){
			$model->cityId = $city["id"];
		}
		}
		
		if ($model->save ()) {
			$model->location = ["LongLabel"=>$model->location.", BO", "Match_addr"=>$model->location];
			return $model;
		}
		else{
			return $model;
		}
		return $model->findOne($active->id);
			
		
	}
	
	public function actionUpdate($id) {
		//$data = json_decode ( file_get_contents ( "php://input" ), true );
		//return $id;
		$data = Yii::$app->request->post();
		$model = \api\models\Biker::findOne($id);
		$model->attributes = $data;
		if(isset($data["location"])){
			$location = json_decode($data["location"], true);
			$sqlCity = "SELECT * FROM plc_cities WHERE name LIKE :cityName AND countryId = 27";
			$city = Yii::$app->db->createCommand($sqlCity, [":cityName"=>"%".$location["City"]."%"])->queryOne();
			$model->location = $location["Match_addr"];
			//return $model->location;
			if($city){
				$model->cityId = $city["id"];
			}
		}
		if ($model->save ()) {
			$model->location = ["LongLabel"=>$model->location.", BO", "Match_addr"=>$model->location];
			return $model;
		}
		return $model;
	}
	
	public function actionCheck(){
		$id= Yii::$app->user->identity->id;
		$model = \api\models\Biker::find()->where("FROM_UNIXTIME(createAt, '%Y-%m-%d') = CURDATE()")->andWhere(["user_id"=>$id])->one();
		if(!$model)
			$model["status"] = 2;
			return $model;
	}
}