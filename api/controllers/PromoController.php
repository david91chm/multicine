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
class PromoController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Promo';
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
		unset ( $actions ['index'] );
		unset ( $actions ['create'] );
		return $actions;
	}
	
	public function actionIndex() {
		/*$model = new ProviderSearch();
		$provider = $model->search(Yii::$app->request->queryParams);
		return $provider;*/
		$user = Yii::$app->user->identity;
		$sql = "SELECT providerId FROM ins_provider_user WHERE userId=:userId";
		$list = Yii::$app->db->createCommand($sql, [":userId"=>$user->id])->queryColumn();
		$query = Promo::find();
		$query->where(['in', 'providerId', $list]);
		$provider = new ActiveDataProvider([
			'query'=>$query
		]);
		return $provider;
	}
	
	public function actionCreate() {
		//$user = Yii::$app->user->identity;
		$data = Yii::$app->request->post();
		$model = new Promo();
		$model->attributes = $data;
		
		/*$sql = "SELECT providerId FROM ins_provider_user WHERE userId=:userId";
		$list = Yii::$app->db->createCommand($sql, [":userId"=>$user->id])->queryColumn();
		if(!in_array($data["providerId"], $list))
			$model->addError('providerId', 'Id de proveedor inválido');*/
			//print_r($model->getErrors()); exit();
		if($model->save()){
			
			return $model;
		}
		return $model;
	}
	public function actionUpdate($id) {
		//print_r($_FILES['logo']);
		$data = Yii::$app->request->post();
		$model = Promo::findOne($id);
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model->getErrors();
	}
}