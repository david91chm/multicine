<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "usr_person".
 *
 * @property int $id
 * @property string $name
 * @property string $firstName
 * @property string $lastName
 * @property string|null $email
 * @property int|null $phone
 * @property int|null $cellPhone
 * @property string|null $picture
 * @property string|null $docId
 * @property string|null $address
 * @property string|null $city
 * @property string|null $gender
 * @property string|null $birthDate
 * @property string|null $nationality
 * @property int|null $userId
 *
 * @property UsrUsers $user
 */
class Person extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_person';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'firstName', 'lastName'], 'required'],
            [['phone', 'cellPhone', 'userId'], 'integer'],
            [['birthDate'], 'safe'],
            [['name', 'picture', 'address', 'firstName'], 'string', 'max' => 250],
            [['firstName', 'lastName'], 'string', 'max' => 150],
            [['email'], 'string', 'max' => 100],
            [['docId'], 'string', 'max' => 45],
            [['city', 'nationality'], 'string', 'max' => 50],
            [['gender'], 'string', 'max' => 1],
            [['userId'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['userId' => 'id']],
        ];
    }
    
    public function extraFields(){
    	return ['user'];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'firstName' => 'First Name',
            'lastName' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'cellPhone' => 'Cell Phone',
            'picture' => 'Picture',
            'docId' => 'Doc ID',
            'address' => 'Address',
            'city' => 'City',
            'gender' => 'Gender',
            'birthDate' => 'Birth Date',
            'nationality' => 'Nationality',
            'userId' => 'User ID',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'userId']);
    }
}
