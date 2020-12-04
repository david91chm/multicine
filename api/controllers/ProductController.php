<?php

namespace api\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Product;
use api\models\ProviderProduct;
use api\models\ProductAttribute;
use api\models\search\ProductSearch;
use yii\db\IntegrityException;
use api\models\ProductGallery;
use api\models\Files;
use api\models\ProductPoints;

/**
 * Site controller
 */
class ProductController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Product';
	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items',
	];
	protected function verbs() {
		return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'list' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
			'addattribute' => ['POST'],
			//'upattribute' => ['PUT', 'GET', 'POST'],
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
				'except'=>['list', 'offer', 'featured', 'view']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
                        'actions' => ['list', 'offer', 'featured', 'view'],
                        'allow' => true,
                    ],
					[ 
						'allow' => true,
						'roles' => [ 
							'@'
						]
					],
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
		unset ( $actions ['update'] );
		unset ( $actions ['create'] );
		unset ( $actions ['index'] );
		return $actions;
	}
	public function actionIndex($providerId = null) {
		$data = Yii::$app->request->get();
		$findModel = new ProductSearch;
		return $findModel->search($data);
	}
	public function actionCreate() {
		$data = Yii::$app->request->post();
		$model = new Product();
		$model->createdAt = date("U");
		$model->attributes = $data;
		//print_r($data); exit();
		if($model->save()){
			/*$file = Files::findOne(['fileUrl'=>$model->imageUrl]);
			$gal = new ProductGallery();
			$gal->fileId = $file->id;
			$gal->productId = $model->id;
			$gal->save();*/
			return $model;
		}
		return $model;
	}
	public function actionUpdate($id) {
		//print_r($_FILES['logo']);
		$data = Yii::$app->request->post();
		$model = Product::findOne($id);
		$model->attributes = $data;
		if($model->save()){
			
			return $model;
		}
			
		return $model;
	}
	
	public function actionSearch(){
		/*return Yii::$app->request->get();
		return Yii::$app->request->queryParams;*/
		$data = Yii::$app->request->get();
		$findModel = new ProductSearch;
		return $findModel->search($data);
	}
	
	public function actionList($providerId = null) {
		$data = Yii::$app->request->get();
		$findModel = new ProductSearch;
		return $findModel->findList($data);
	}
	
	public function actionFeatured($limit=8) {
		$q = Product::find();
		$q->orderBy(["(SELECT AVG(point) avgPoint FROM ins_product_points WHERE productId = ins_product.id)"=>SORT_DESC]);
		$q->andWhere(['status'=>1])->andWhere("(SELECT AVG(point) avgPoint FROM ins_product_points WHERE productId = ins_product.id)>0")->limit($limit);
		return $q->all();
	}
	
	public function actionOffer() {
		$q = Product::find();
		//$q->select('ins_product.*');
		//$q->addSelect('pm.namePromo, pm.dsc, pm.amountMin, pm.startDate, pm.toDate, pm.active');
		$q->innerJoin('ins_promo pm', 'promoId=pm.id');
		$q->limit=8;
		return $q->all();
	}
	
	public function actionAddattribute() {
		$data = Yii::$app->request->post();
		//return $data;
		$model = new ProductAttribute();
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model;
	}
	public function actionUpattribute($id) {
		$data = Yii::$app->request->post();
		//return $id;
		$model = ProductAttribute::findOne($id);
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model;
	}
	
	public function actionDeleteAttribute($id) {
		$model = ProductAttribute::findOne($id);
		$model->delete();
	}
	
	public function actionDelete($id) {
		$model = $this->modelClass::findOne($id);
		try {
			$model->delete();
			return ['message'=>'Eliminado'];
			
		}catch (IntegrityException $e) {
			throw new \yii\web\HttpException(500,"No se puede eliminar, hay productos agregados a la categoría.", 405);			
		}
	}
	
	/***************************Gallery***************************/
	public function actionAddGallery() {
		$data = Yii::$app->request->post();
		//return $data;
		$model = new ProductGallery();
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model;
	}
	
	public function actionUpdateGallery($id) {
		$data = Yii::$app->request->post();
		//return $data;
		$model = ProductGallery::findOne($id);
		$model->attributes = $data;
		if($model->save())
			return $model;
		return $model;
	}
	
	public function actionDeleteGallery($id) {
		$model = ProductGallery::findOne($id);
		$model->delete();
	}
	
	public function actionAddPoint() {
		$data = Yii::$app->request->post();
		$model = new ProductPoints;
		$user = Yii::$app->user->identity;
		if($user){
			$data["userId"] = $user->id;
		}
		else{
			//$ser
		}
		$model->dateIn = date("Y-m-d H:i:s");
		$md = $model->findOne(["userId"=>$data["userId"], "productId"=>$data["productId"]]);
		if($md)
			$model = $md;
		$model->attributes = $data;
		if($model->save()){
			$model->point = $model->getAverage();
			return $model;
		}
		return $model;
	}
	
	public function actionDeletePoint() {
		$data = Yii::$app->request->post();
		$model = ProductPoints::findOne(["userId"=>$data["userId"], "productId"=>$data["productId"]]);
		$model->delete();
	}
}