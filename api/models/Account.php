<?php

namespace api\models;

use Yii;
use yii\base\Model;
use common\models\User;

class Account extends Model{
	public $id, $username, $email, $uid, $providerId;
	public $password, $password2, $profileId;
	public $firstName, $lastName, $cellPhone, $docId, $address, $cityId, $gender, $birthDate;
	public $picture;
	
	public $drivingLicense, $referenceData, $transportVehicle, $turn, $commitment, $doc, $obs;
	function Account() {
		;
	}
	
	public function rules()
	{
		return [
			['username', 'trim'],
			['username', 'unique', 'targetClass' => '\common\models\User', 'targetAttribute' => 'username', 'message' => 'Este nombre de usuario ya ha sido tomado.'],
			['username', 'string', 'min' => 4, 'max' => 20],
			
			['email', 'trim'],
			['email', 'email'],
			['email', 'string', 'max' => 70],
			['email', 'unique', 'targetClass' => '\common\models\User', 'when'=>function ($model) {
				//$this->
				$user = \api\models\Users::findOne(["email"=>$model->email]);
				if($model->id && $model->email==$user->email){
					return false;
				};
				return true; // or other function for get current username
			}],
			[['profileId'], 'integer'],
			['profileId', 'exist', 'targetClass' => '\api\models\Profile', 'targetAttribute' => 'id'],
				
			[['password', 'password2'], 'required', 'on'=>['resetpassword']],
			[['password', 'password2'], 'string', 'min' => 6, 'max'=>30],
			['password2', 'compare', 'compareAttribute'=>'password', 'message'=>'Las contraseñas no coinciden'],
				
			[['firstName', 'lastName', 'address', 'uid', 'providerId'], 'trim'],
			[['firstName', 'lastName'/*, 'docId', 'birthDate', 'cityId'*/], 'required'],
			[['firstName', 'lastName', 'address', 'picture'], 'string'],
			['birthDate', 'date', 'format'=>'php:Y-m-d'],
			[['cellPhone'], 'match', 'pattern' => '/^\d{8}$/', 'message' => 'Field must contain exactly 8 digits.'],
			
			[['drivingLicense', 'referenceData', 'turn', 'commitment', 'doc', 'obs'], 'string'],
			['transportVehicle', 'integer'],
			['profileId', 'validateCarrier']
		];
	}
	
	public function validateCarrier($attr){
		if($this->$attr==4){
			//print "ss";
			if(!$this->drivingLicense)
				$this->addError("drivingLicense", "Licencia no puede estar vacío.");
			if(!$this->referenceData)
				$this->addError("referenceData", "Dato de referencia no puede estar vacío.");
			if(!$this->turn)
				$this->addError("turn", "turno no puede estar vacío.");
			/*if(!$this->commitment)
				$this->addError("commitment", "Compromiso no puede estar vacío.");*/
			if(!$this->transportVehicle)
				$this->addError("transportVehicle", "Vehículo de transporte no puede estar nulo.");
		}
	}
	
	public static function getAccount($id, $a = false) {
		$status = $a? "" :" and u.status=1";
		$sql="SELECT u.id, u.username, u.email, u.status, u.uid, u.providerId, u.created_at createdAt, u.updated_at updatedAt, u.access_token, u.profileId, u.uid, u.providerId,  p.name, p.firstName, p.lastName, p.cellPhone, p.picture, p.docId, p.address, p.city, p.gender, u.verification_token FROM usr_users u INNER JOIN usr_person p ON p.userId=u.id WHERE u.id=:uid";
		$user = Yii::$app->db->createCommand($sql, [":uid"=>$id])->queryOne();
		if(isset($user) && $user["picture"]=="")
			$user["picture"] = $user["picture"]?$user["picture"]:Yii::$app->urlMedia->createAbsoluteUrl('/') . "user.png";
		return $user;
	}
	
	public function saved($id=null){
		/* if($id===null)
			$id = Yii::$app->user->identity->id;*/
		$user = new User();
		$user->username = $this->username?$this->username:$user->username;
		$user->email = $this->email?$this->email:$user->email;
		$user->profileId = $this->profileId?$this->profileId:$user->profileId;
		$user->status = 0;
		$user->uid = $this->uid;
		$user->providerId = $this->providerId;
		//$user->verification_token = uniqid();
		//print $user->uid; exit();
		if($this->password){
			$user->generateAuthKey();
			$user->setPassword($this->password);			
			$user->access_token = $user->getUniqueAccessToken();
			$user->status = 1;
		}
		else{
			$user->verification_token = uniqid();
		}
		//print $this->picture." ".$id; exit();
		if($user->save()){
			$person = new \api\models\Person();
			$person->name = $this->firstName." ".$this->lastName;
			$person->firstName = $this->firstName;
			$person->lastName = $this->lastName;
			$person->email = $this->email;
			$person->address = $this->address;
			$person->cellPhone = $this->cellPhone;
			$person->picture = $this->picture;
			$person->userId = $user->id;
			$person->save();
			//return $person;
		}
		if($this->drivingLicense){
			$carrier = new Carrier();
			$carrier->drivingLicense = $this->drivingLicense;
			$carrier->referenceData = $this->referenceData;
			$carrier->transportVehicle = $this->transportVehicle;
			$carrier->turn = $this->turn;
			$carrier->commitment = $this->commitment;
			$carrier->doc = $this->doc;
			$carrier->obs = $this->obs;
			$carrier->userId = $user->id;
			$carrier->save();
			//return $carrier->getErrors();
		}
		$this->sendEmail($user);
		//print_r($user->getErrors());
		return $user;
	}
	
	protected function sendEmail($user){
		return Yii::$app
		->mailer
		->compose(
			['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
			['user' => $user]
			)
			->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
			->setTo($this->email)
			->setSubject('Account registration at ' . Yii::$app->name)
			->send();
	}
}