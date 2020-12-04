<?php
namespace api\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class SignupForm extends Model
{
    //public $username;
    //public $password, $password2;
	public $profileId, $email, $uid, $providerId;
    public $firstName, $lastName, $cellPhone, $address;
    public $logo, $businessCategoryId, $certificate, $license, $companyFoundation, $contract;
    public $nit, $businessName, $businessAddress, $cityId, $latitude, $longitude;
    public $logoFile, $certificateFile, $licenseFile, $companyFoundationFile, $contractFile;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
        	['email', 'trim'],
        	[['email', 'firstName', 'lastName', 'cellPhone', 'businessCategoryId', 'nit', 'businessName', 'businessAddress', 'cityId'], 'required'],
        	[['profileId', 'businessCategoryId', 'nit', 'cityId'], 'integer'],
        	[['profileId'], 'exist', 'targetClass' => '\api\models\Profile', 'targetAttribute' => 'id'],
        	[['businessCategoryId'], 'exist', 'targetClass' => '\api\models\BusinessCategory', 'targetAttribute' => 'id'],
        	[['cityId'], 'exist', 'targetClass' => '\api\models\Cities', 'targetAttribute' => 'id'],
        	[['businessName'], 'unique', 'targetClass' => '\api\models\Provider', 'targetAttribute' => 'name'],
        	[['logo', 'certificate', 'license', 'companyFoundation', 'contract'], 'string', 'max' => 200],
        	
        	['email', 'string', 'max' => 70],
        	['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Esta dirección de correo electrónico ya ha sido usada.'],
        	//[['password', 'password2'], 'required'],
        	//[['password', 'password2'], 'string', 'min' => 6, 'max'=>30],
        	//['password2', 'compare', 'compareAttribute'=>'password', 'message'=>'Las contraseñas no coinciden'],
        	
        	[['firstName', 'lastName', 'address', 'logo'], 'trim'],
        	[['firstName', 'lastName'], 'required'],
        	[['firstName', 'lastName', 'address', 'uid', 'providerId'], 'string'],
        	[['cellPhone'], 'match', 'pattern' => '/^\d{8}$/', 'message' => 'Field must contain exactly 8 digits.'],
        	[['logoFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpeg, jpg'],
        	[['certificateFile', 'licenseFile', 'companyFoundationFile', 'contractFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
        	[['latitude', 'longitude'], 'number'],
        	[['address', 'businessAddress'], 'string', 'max'=>250]
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function signup(){
    	
    	
    	if (!$this->validate()) {
    		return null;
    	}
    	
    	$user = new User();
    	$user->profileId = $this->profileId;
    	//$user->username = $this->username;
    	$user->email = $this->email;
    	$user->status = 0;
    	$user->uid = $this->uid;
    	$user->providerId = $this->providerId;
    	//$user->setPassword($this->password);
    	//$user->generateAuthKey();
    	//$user->generatePasswordResetToken();
    	//$user->generateEmailVerificationToken();
    	//$user->verification_token = Yii::$app->security->generateRandomString();
    	$user->verification_token = uniqid();
    	$user->save();
    	//print_r($user->getErrors());
    	
    	$person = new \api\models\Person();
    	$person->name = $this->firstName." ".$this->lastName;
    	$person->firstName = $this->firstName;
    	$person->lastName = $this->lastName;
    	$person->email = $this->email;
    	$person->address = $this->address;
    	$person->cellPhone = $this->cellPhone;
    	$person->userId = $user->id;
    	$person->save();
    	//print_r($person->getErrors());
    	
    	$provider = new \api\models\Provider();
    	$provider->name = $this->businessName;
    	$provider->businessName = $this->businessName;
    	$provider->nit = $this->nit;
    	$provider->logo = $this->logo;
    	$provider->address = $this->businessAddress;
    	$provider->businessCategoryId = $this->businessCategoryId;
    	$provider->certificate = $this->certificate;
    	$provider->license = $this->license;
    	$provider->companyFoundation = $this->companyFoundation;
    	$provider->contract = $this->contract;
    	$provider->cityId = $this->cityId;
    	$provider->latitude = $this->latitude;
    	$provider->longitude = $this->longitude;
    	$provider->save();
    	/*print_r($provider->getErrors());
    	exit();*/
    	
    	$provUser = new ProviderUser();
    	$provUser->providerId = $provider->id;
    	$provUser->userId = $user->id;
    	$provUser->save();
    	$this->sendEmail($user);
    	/*if($user->save()){
    		$person = new \api\models\Person();
    		$person->name = $this->firstName." ".$this->lastName;
    		$person->firstName = $this->firstName;
    		$person->lastName = $this->lastName;
    		$person->email = $this->email;
    		$person->address = $this->address;
    		$person->cellPhone = $this->cellPhone;
    		$person->userId = $user->id;
    		$person->save();
    		$this->sendEmail($user);
    	}*/
    	
    	return $user;
    	
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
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
