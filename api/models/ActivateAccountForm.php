<?php

namespace api\models;

use common\models\User;
use yii\base\InvalidArgumentException;
use yii\base\Model;

class ActivateAccountForm extends Model
{
    /**
     * @var string
     */
    public $token;
    public $username, $password, $repeatPassword;

    /**
     * @var User
     */
    private $_user;


    /**
     * Creates a form model with given token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws InvalidArgumentException if token is empty or not valid
     */
    public function __construct($token, array $config = []){
        if (empty($token) || !is_string($token)) {
            throw new InvalidArgumentException('Verify email token cannot be blank.');
        }
        $this->_user = User::findByVerificationToken($token);
        if (!$this->_user) {
            throw new InvalidArgumentException('Wrong verify email token.');
        }
        parent::__construct($config);
    }

    public function rules(){
    	return [
    		[['username', 'password', 'repeatPassword'], 'required'],
    		['username', 'unique', 'targetClass' => '\common\models\User'],
    		['username', 'match', 'pattern' => '/^[0-9a-zA-Z]+$/', 'message' => 'Sólo números y letras sin espacios'],
    		[['repeatPassword'], 'compare', 'compareAttribute' => 'password', 'message' => 'Las contrasenas no coenciden'],
    	];
    }
    
    
    /**
    * Verify email
    *
    * @return User|null the saved model or null if saving fails
    */
    public function verifyKey(){
    	$user = $this->_user;
    	//return $user;
    	return $user;
    }
    public function activated(){
        $user = $this->_user;
        $user->username = $this->username;
        $user->setPassword($this->password);
        $user->status = User::STATUS_ACTIVE;
        $user->access_token = $user->getUniqueAccessToken();
        $user->generateAuthKey();
        $user->verification_token = null;
        //$user->generateEmailVerificationToken();
        //return $user;
        /*print_r($user);
        exit();*/
        
        return $user->save(false) ? $user : null;
    }
}
