<?php

namespace api\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Provider;
use api\models\ProviderUser;
use api\models\search\ProviderSearch;
use api\models\ProviderSchedule;

/**
 * Site controller
 */
class ProviderController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Provider';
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
		$model = new ProviderSearch();
		$provider = $model->search(Yii::$app->request->queryParams);
		return $provider;
	}
	
	public function actionList() {
		$model = new ProviderSearch();
		$provider = $model->searchWeb(Yii::$app->request->queryParams);
		return $provider;
	}
	
	public function actionCreate() {
		$data = Yii::$app->request->post();
		$model = new Provider();
		$model->attributes = $data;
		//print_r($data); exit();
		if($model->save()){
			$up = new ProviderUser();
			$up->providerId = $model->id;
			if(isset($data["userId"]))
				$up->userId = $data["userId"];
			else
				$up->userId = Yii::$app->user->identity->id;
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
		return $model;
	}
	
	public function actionAddSchedule() {
		$data = Yii::$app->request->post();
		$model = new ProviderSchedule();
		$model->status = 1;
		$model->attributes = $data;
		//print_r($data); exit();
		if($model->save()){
			$up = new ProviderUser();
			$up->providerId = $model->id;
			if(isset($data["userId"]))
				$up->userId = $data["userId"];
				else
					$up->userId = Yii::$app->user->identity->id;
					$up->save();
					return $model;
		}
		return $model;
	}
	
	public function actionUpdateSchedule($id) {
		$data = Yii::$app->request->post();
		$model = ProviderSchedule::findOne($id);
		$model->attributes = $data;
		//print_r($data); exit();
		if($model->save()){
			return $model;
		}
		return $model;
	}
	
	public function actionListSchedule1() {
		$model = new \api\models\ProviderSchedule();
		return $model->listConfig();
	}
	
	public function actionListSchedule($id) {
		$model = \api\models\ProviderSchedule::find();
		$model->andWhere(["providerId"=>$id]);
		return $model->all();
	}
	
	public function actionListScheduleView($id) {
		$model = \api\models\ProviderSchedule::findOne($id);
		return $model;
	}
}
