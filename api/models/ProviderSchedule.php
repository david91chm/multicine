<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_provider_schedule".
 *
 * @property int $id
 * @property int $configTime
 * @property string|null $hourBeg
 * @property string|null $hourEnd
 * @property int|null $status
 * @property int $providerId
 * @property string|null $customHours
 *
 * @property InsProvider $provider
 */
class ProviderSchedule extends \yii\db\ActiveRecord {
    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'ins_provider_schedule';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['dayMin', 'dayMax', 'hourBeg', 'hourEnd', 'providerId'], 'required'],
            [['status', 'providerId', 'dayMax', 'dayMin'], 'integer'],
            [['hourBeg', 'hourEnd', 'description'], 'safe'],
            [['description'], 'string', 'max' => 250],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'hourBeg' => 'Hora Inicio',
            'hourEnd' => 'Hora Fin',
            'status' => 'Estado',
            'providerId' => 'Provider',
        	'dayMin'=>'Día inicio',
        	'dayMax'=>'Día Fin',
            'description' => 'Descripción',
        ];
    }
    
    public function fields()
    {
    	$fields=parent::fields();
    	/*$fields['configName'] = function($model){
    		$sql = "SELECT * FROM `ins_provider_schedule` WHERE 4 BETWEEN `dayMin` AND `dayMax` AND '23:13:00' BETWEEN hourBeg AND hourEnd AND providerId= 5";
    		return 1;
    	};*/
    	//unset($fields['id']);
    	return $fields;
    }

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvider() {
        return $this->hasOne(Provider::className(), ['id' => 'providerId']);
    }
    
    public function listConfig($pos = null){
    	return [
    		'1'=>[
    			'key'=>1,
    			'text'=>'Lunes a Viernes',
    			'min'=>1,
    			'max'=>5
    		],
    		'2'=>[
    			'key'=>2,
    			'text'=>'Lunes a Sábado',
    			'min'=>1,
    			'max'=>5
    		],
    		'3'=>[
    			'key'=>3,
    			'text'=>'Lunes a domingo',
    			'min'=>1,
    			'max'=>5
    		],
    		'4'=>[
    			'key'=>4,
    			'text'=>'Martes a domingo',
    			'min'=>2,
    			'max'=>7
    		],
    		'5'=>[
    			'key'=>5,
    			'text'=>'Fines de semana',
    			'min'=>6,
    			'max'=>7
    		],
    		'6'=>[
    			'key'=>6,
    			'text'=>'Sábados',
    			'min'=>6,
    			'max'=>6
    		],
    		'7'=>[
    			'key'=>7,
    			'text'=>'Domingos',
    			'min'=>7,
    			'max'=>7
    		],
    		/*'8'=>[
    			'key'=>8,
    			'text'=>'Feriados'
    		]*/
    	];
    }
}
