<?php

namespace api\controllers;

use yii;
use yii\rest\ActiveController;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Provider;
use api\models\Provideruser;
use api\models\Attributes;
use yii\data\ActiveDataProvider;

/**
 * Site controller
 */
class AttributesController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Attributes';
	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items',
	];
	protected function verbs() {
		return [ 
			'index' => ['GET','HEAD'],
			'list' => ['GET', 'HEAD'],
			'view' => ['GET', 'HEAD'],
			'create' => ['POST'],
			'update' => ['POST'],
			'delete' => ['DELETE']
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
				],
				'except'=>['list']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
						'actions' => ['list'],
						'allow' => true,
					],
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
					//'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'accept', 'Authorization'],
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
		//unset ( $actions ['update'] );
		//unset ( $actions ['create'] );
		return $actions;
	}
	
	public function actionList($providerId = null) {
		//$data = Yii::$app->request->get();
		$query = Attributes::find();
		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);
		
		return $dataProvider;
	}
	
	public function actionCreate() {
		$data = Yii::$app->request->post();
		$model = new Provider();
		$model->attributes = $data;
		//print_r($data); exit();
		if($model->save()){
			$up = new Provideruser();
			$up->providerId=$model->id;
			$up->userId = $data["userId"];
			$up->save();
			return $model;
		}
		return $model;
	}
	public function actionUpdate($id) {
		//print_r($_FILES['logo']);
		$data = Yii::$app->request->post();
		$model = Provider::findOne($id);
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model->getErrors();
	}
}