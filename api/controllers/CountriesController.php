<?php

namespace api\controllers;

use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\States;
use yii\data\ActiveDataProvider;
use api\models\Cities;
use api\models\Countries;
use api\models\search\StatesSearch;
use api\models\search\CitiesSearch;

/**
 * Site controller
 */
class CountriesController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Countries';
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
		//unset ( $actions ['update'] );
		//unset ( $actions ['create'] );
		return $actions;
	}
	
	public function actionIndex() {
		//return \Yii::$app->request->get();
		$model = Countries::find();
		$provider = new ActiveDataProvider([
			'query'=>$model
		]);
		return $provider;
	}
	
	public function actionStates() {
		$findModel = new StatesSearch();
		$findModel->countryId = 27;
		$provider = $findModel->search(\Yii::$app->request->queryParams);
		/*$model = States::find()->andWhere(['countryId'=>$countryId]);
		$provider = new ActiveDataProvider([
			'query'=>$model
		]);*/
		return $provider;
	}
	
	public function actionAddStates() {
		$data = \Yii::$app->request->post();
		$model = new States();
		$model->attributes = $data;
		$model->save();
		return $model;
	}
	
	public function actionCities() {
		$findModel = new CitiesSearch();
		$findModel->countryId = 27;
		$provider = $findModel->search(\Yii::$app->request->queryParams);
		/*$model = States::find()->andWhere(['countryId'=>$countryId]);
		 $provider = new ActiveDataProvider([
		 'query'=>$model
		 ]);*/
		return $provider;
	}
	
	public function actionAddCities() {
		$data = \Yii::$app->request->post();
		$model = new Cities();
		$model->attributes = $data;
		$model->save();
		return $model;
	}

}