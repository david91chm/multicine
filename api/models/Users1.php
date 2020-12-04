<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string $typeuser_id
 * @property string $email
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string $access_token
 */
class Users extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_users';
    }
	/*public function fields() {
        return ['id' => 'id', 'email' => 'Email'];
    }*/
	
	public function fields2() {

        return ['id' => 'idp', 'name' => 'name'];

    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
			['username', 'trim'],
            [['auth_key', 'email', 'created_at'], 'required'],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['username', 'password_hash', 'password_reset_token', 'email', 'verification_token'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['password_reset_token'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'auth_key' => 'Auth Key',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'email' => 'Email',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'verification_token' => 'Verification Token',
        ];
    }
    public static function getUserId($id) {
    	$sql="SELECT u.id, u.username, u.email, u.typeuser_id, u.access_token, u.user_id, p.name, p.first_name, p.last_name, p.phone, p.cell_phone, p.picture AS image_url, p.address, p.city, p.gender, p.birth_date, u.created_at AS createdAt, u.updated_at AS updatedAt FROM usr_users u INNER JOIN usr_person p ON u.id=p.user_id WHERE u.id=:idu";
    	$user = Yii::$app->db->createCommand($sql, [':idu'=>$id])->queryOne();
    	return $user;
    }
}
