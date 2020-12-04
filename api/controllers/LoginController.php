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

/**
 * Site controller
 */
class LoginController extends \yii\rest\ActiveController{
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
				'except' => ['login', 'resetpassword', 'create', 'signup', 'check-login', 'index'],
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
                        'actions' => ['login', 'error', 'create', 'signup', 'check-login', 'index'],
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
        return $actions;
    }
	public function actionIndex(){
		$data = json_decode(file_get_contents("php://input"), true);
		if(isset($data["model"])){
			$data = $data["model"];
		}
		print_r($data);
        $model = new \common\models\LoginForm();
		$model->username = $data["username"];
		$model->password = $data["password"];
        if ($user = $model->loginApi()) {
            return [
                'access_token' => $user->access_token,
            	'user_id'=>$user->user_id,
            	'typeuser_id'=>$user->typeuser_id,
            	'email'=>$user->email
            ];
        } else {
            return $model;
        }
	}
	public function actionCreate(){
		$data = Yii::$app->request->post();
		$model = new \common\models\LoginForm();
		$model->username = $data["username"];
		$model->password = $data["password"];
		if ($user = $model->loginApi()) {
			return Account::getAccount($user->id);
		} else {
			return $model;
		}
	}
	
	public function actionUpdate($id){
		$data = json_decode(file_get_contents("php://input"), true);
		
		$model = Users::findOne($id);
		$psn = \api\models\Person::findOne(["user_id"=>$model->id]);
		if(isset($data["model"])){
			$data = $data["model"];
		}
		$model->username = $data["username"]!=""?$data["username"]:null;
		$model->email = $data["email"];
		$model->status = $data["status"];
		$model->typeuser_id = $data["typeuser_id"];
		$model->updated_at = $data["updated_at"];
		$psn->attributes = $data;
		$psn->user_id = $model->id;
		//print_r($model->attributes); exit();
		//print_r($data); exit(); 1580224358 1580242074
		if($model->save()){
			if($psn->save())
				return Users::getUserId($model->id);
			else
				return $psn->getErrors();
		}
		else
			return $model->getErrors();
	}
	
	public function actionSignup(){
		$data = json_decode(file_get_contents("php://input"), true);
		//header('Access-Control-Allow-Origin: *');
		$psn = new \api\models\Person;
		//$this->modelClass = 'api\models\Person';
		
		$model = new SignupForm();
		if (isset ( $data ["model"] )) {
			$model->attributes = $data ["model"];
			if(!isset($data ["model"]["password"]))
				$model->password = substr( md5(microtime()), 1, 8);
			$psn->attributes = $data ["model"];
			$user=$model->signup($psn);
			if(isset($user->id)){
				return Users::getUserId($user->id);
			}
			else
				return $user;
		}
	}
	
	public function actionLogin(){
		$data = json_decode(file_get_contents("php://input"), true);
		if(isset($data["model"])){
			$data = $data["model"];
		}
        $model = new \common\models\LoginForm();
		$model->username = $data["username"];
		$model->password = $data["password"];
        if ($user = $model->loginApi()) {
            return [
                'access_token' => $user->access_token,
            	'user_id'=>$user->user_id,
            	'typeuser_id'=>$user->typeuser_id,
            	'email'=>$user->email
            ];
        } else {
            return $model;
        }
    }
	public function actionView($id){
		//$model = \api\models\Users::findOne($id);
		/*$q = \api\models\Users::find();
		$q->select("usr_users.*", "usr_person.name")
		$q->innerJoin("usr_person.user");/*
		return $model;*/

		$query = new \yii\db\Query();
		$model = $query->from(['u' => 'usr_users'])
			->select(['u.id','u.email', 'u.status', 'u.typeuser_id', 'u.user_id', 'p.name', 'p.first_name','p.last_name', 'p.phone', 'p.picture', 'p.address', 'p.city', 'p.gender', 'p.birth_date'])
			//->innerJoin(['i' => 'pdl_inspector'],'u.id = inspector_id')
			->leftJoin(['p'=>'usr_person'],'p.user_id = u.id')
			->andWhere(['u.id'=>(int) $id])
			->one();
		return $model;
	}
	public function actionMe(){
		$id = Yii::$app->user->identity->id;
		$query = new \yii\db\Query();
		$model = $query->from(['u' => 'usr_users'])
			->select(['u.id','u.email', 'u.status', 'u.typeuser_id', 'u.user_id', 't.tipousuario AS role', 'u.providerId', 'p.name', 'p.first_name','p.last_name', 'p.phone', 'p.picture', 'p.address', 'p.city', 'p.gender', 'p.birth_date'])
			//->innerJoin(['i' => 'pdl_inspector'],'u.id = inspector_id')
			->leftJoin(['p'=>'usr_person'],'p.user_id = u.id')
			->leftJoin(['t'=>'usr_typeuser'],'u.typeuser_id = t.id')
			->andWhere(['u.id'=>(int) $id])
			->one();
		$model["picture"] = $model["picture"]?$model["picture"]:Yii::$app->urlMedia->createAbsoluteUrl('/') . "user.png";
		//print_r($model); exit();
		return $model;
	}
	public function actionCheckLogin($uid) {
		$user = Users::findOne(["user_id"=>$uid]);
		if($user)
			return true;
		return false;
	}
}