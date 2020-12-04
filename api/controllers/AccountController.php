<?php
namespace api\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Users;
use api\models\SignupForm;
use api\models\Account;
use yii\db\Query;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use api\models\ActivateAccountForm;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;

/**
 * Site controller
 */
class AccountController extends \yii\rest\ActiveController{
    public $modelClass = 'api\models\Users';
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
	
	public function behaviors(){
		return [
			'authenticator'=>[
				'class' => CompositeAuth::className(),
				'except' => ['login', 'resetpassword', 'create-user', 'signup', 'check-login', 'key', 'activate'],
				'authMethods' => [
					HttpBasicAuth::className(),
					HttpBearerAuth::className(),
					QueryParamAuth::className(),
				],
			],
			'access' => [
				'class' => \yii\filters\AccessControl::className(),
				'rules' => [
					[
                        'actions' => ['login', 'error', 'create-user', 'signup', 'check-login', 'key', 'activate'],
                        'allow' => true,
                    ],
					[
						//'actions' => ['me', 'view', 'index', 'update'],
						'allow' => true,
						'roles' => ['@'],
					],
				],
				
				'denyCallback' => function ($rule, $action) {
					throw new \yii\web\ForbiddenHttpException('No tienes permiso para acceder a esta página');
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
		$actions = parent::actions();
		unset($actions['create']);
		unset($actions['update']);
        unset($actions['view']);
        unset($actions['index']);
        unset($actions['delete']);
        return $actions;
    }
	public function actionIndex(){
		$model = new Query();
		$model->from('usr_users u');
		$model->select('u.id, u.username, u.email, u.status, u.created_at, u.updated_at, u.profileId, p.name, p.firstName, p.lastName, p.cellPhone, p.picture, p.docId, p.address, p.city, p.gender')
		//->from('usr_users u')
		->leftJoin('usr_person p', 'p.userId=u.id');
		/*$model = Person::find();
		$model->alias('p');
		//$model->from('usr_users u');
		//$model->select('user.id, user.username, u.email, u.status, u.created_at createdAt, u.updated_at updatedAt, u.profileId, p.name, p.firstName, p.lastName, p.cellPhone, p.picture, p.docId, p.address, p.city, p.gender');
		$model->select(['usr_users.id','username', 'p.name']);
		$model->joinWith('user')->select('name, firstName, username');*/
		/*$model->joinWith(['people p'=>function($query){
			$query->select('p.name');
		}]);*/
		$provider = new ActiveDataProvider([
			'query'=>$model
		]);
		/*if (!$query->validate()) {
			return $provider;
		}*/
		
		return $provider;
	}
	public function actionCreate(){
		$model = new SignupForm();
		$model->profileId = 2;
		$data = Yii::$app->request->post();
		//print_r($data); exit();
		$model->attributes = $data;
		
		$file = UploadedFile::getInstancesByName('logoFile');
		$model->logoFile = isset($file[0])?$file[0]:null;
		if($model->logoFile){
			$logo = $model->logoFile->extension."_".time().".".$model->logoFile->extension;
			$model->logo = Yii::$app->urlMedia->createAbsoluteUrl('')."logos/".$logo;
		}
		
		$file = UploadedFile::getInstancesByName('certificateFile');
		$model->certificateFile = isset($file[0])?$file[0]:null;
		if($model->certificateFile){
			$certificate = $model->certificateFile->extension."_cert_".time().".".$model->certificateFile->extension;
			$model->certificate = Yii::$app->urlMedia->createAbsoluteUrl('')."docs/".$certificate;
			//$model->certificate = Yii::$app->urlMedia->createAbsoluteUrl('')."products/".$certificate;
		}
		
		$file = UploadedFile::getInstancesByName('licenseFile');
		$model->licenseFile = isset($file[0])?$file[0]:null;
		if($model->licenseFile){
			$license = $model->licenseFile->extension."_lic_".time().".".$model->licenseFile->extension;
			$model->license = Yii::$app->urlMedia->createAbsoluteUrl('')."docs/".$license;
		}
		
		$file = UploadedFile::getInstancesByName('companyFoundationFile');
		$model->companyFoundationFile = isset($file[0])?$file[0]:null;
		if($model->companyFoundationFile){
			$companyFoundation = $model->companyFoundationFile->extension."_fnd_".time().".".$model->companyFoundationFile->extension;
			$model->companyFoundation = Yii::$app->urlMedia->createAbsoluteUrl('')."docs/".$companyFoundation;
		}
		
		$file = UploadedFile::getInstancesByName('contractFile');
		$model->contractFile = isset($file[0])?$file[0]:null;
		if($model->contractFile){
			$contract = $model->contractFile->extension."_cnt_".time().".".$model->contractFile->extension;
			$model->contract = Yii::$app->urlMedia->createAbsoluteUrl('')."docs/".$contract;
		}
		
		//print $model->logo;
		if ($model->validate() && $user = $model->signup()) {
			if($model->logoFile){
				$model->logoFile->saveAs(Yii::getAlias('@media').'/logos/' . $logo);
			}
			if($model->certificateFile){
				$model->certificateFile->saveAs(Yii::getAlias('@media').'/docs/' . $certificate);
			}
			
			if($model->licenseFile){
				$model->licenseFile->saveAs(Yii::getAlias('@media').'/docs/' . $license);
			}
			
			if($model->companyFoundationFile){
				$model->companyFoundationFile->saveAs(Yii::getAlias('@media').'/docs/' . $companyFoundation);
			}
			
			if($model->contractFile){
				$model->contractFile->saveAs(Yii::getAlias('@media').'/docs/' . $contract);
			}
			return Account::getAccount($user->id, true);
		}
		return $model;
	}
	
	public function actionUpdate($id){
		$model = new Account();
		$data = Yii::$app->request->post();
		//print_r($data); exit();
		$model->attributes = $data;
		$model->id = $id;
		if ($model->validate() && $model = $model->saved($id)) {
			//print "Si";
			return Account::getAccount($model->id, true);
		}
		return $model;
	}
	
	public function actionCreateUser(){
		$model = new Account();
		$data = Yii::$app->request->post();
		//print_r($data); exit();
		$model->attributes = $data;
		if ($model->validate() && $user = $model->saved()) {
			//print "Si";
			return Account::getAccount($user->id, true);
		}
		return $model;
	}
	
	public function actionView($id){
		$model = Account::getAccount($id, true);
		return $model;
	}
	public function actionMe(){
		$id = Yii::$app->user->identity->id;
		$model = Account::getAccount($id, true);
		//print_r($model); exit();
		return $model;
	}
	
	public function actionDelete($id){
		$user = Users::findOne($id);
		$user->delete();
	}
	
	public function actionCheckLogin($uid) {
		$user = Users::findOne(["user_id"=>$uid]);
		if($user)
			return true;
		return false;
	}
	
	public function actionKey($token){
		try {
			$model = new ActivateAccountForm($token);
		} catch (InvalidArgumentException $e) {
			throw new BadRequestHttpException($e->getMessage());
		}
		if ($user = $model->verifyKey()) {
			return ['key'=>$user->verification_token];
			/*if (Yii::$app->user->login($user)) {
				Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
				return $this->goHome();
			}*/
		}
	}
	
	public function actionActivate($token){
		try {
			$model = new ActivateAccountForm($token);
		} catch (InvalidArgumentException $e) {
			throw new BadRequestHttpException($e->getMessage());
		}
		$model->attributes = Yii::$app->request->post();
		if ($model->validate() && $user = $model->activated()) {
			return ['token'=>$user->access_token];
			/*if (Yii::$app->user->login($user)) {
			 Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
			 return $this->goHome();
			 }*/
		}
		return $model;
	}
}