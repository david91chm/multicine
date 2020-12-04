<?php

namespace api\models;

use Yii;

/**
 * This is the model class for table "ins_provider".
 *
 * @property int $id
 * @property int|null $code
 * @property int|null $nit
 * @property string|null $businessName
 * @property string $name
 * @property string $logo
 * @property string|null $about
 * @property string $address
 * @property string|null $phone
 * @property int|null $cellPhone
 * @property string $email
 * @property int|null $cityId Ciudad/Municipio
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int|null $createdAt
 * @property int|null $updatedAt
 * @property int|null $providerId
 * @property int|null $sort
 * @property int|null $businessCategoryId
 *
 * @property InsHascomission[] $insHascomissions
 * @property Provider $provider
 * @property Provider[] $providers
 * @property InsProviderproductid[] $insProviderproducts
 * @property InsProvideruser[] $insProviderusers
 */
class Provider extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
	public $imageFile;
    public static function tableName()
    {
        return 'ins_provider';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'nit', 'cellPhone', 'cityId', 'createdAt', 'updatedAt', 'providerId', 'sort', 'businessCategoryId'], 'integer'],
            [['name', 'logo', 'address', 'businessCategoryId', 'nit'], 'required'],
            [['about'], 'string'],
			[['createdAt'], 'default', 'value'=>date('U')],
			[['updatedAt'], 'default', 'value'=>date('U'), 'isEmpty'=>function(){ return true;}],
            [['latitude', 'longitude'], 'number'],
            [['businessName'], 'string', 'max' => 150],
            [['name'], 'string', 'max' => 100],
            [['logo', 'email'], 'string', 'max' => 70],
            [['address'], 'string', 'max' => 250],
            [['certificate', 'license', 'companyFoundation'], 'string', 'max' => 200],
            [['phone'], 'string', 'max' => 45],
            [['name'], 'unique'],
            [['code'], 'unique'],
        	//[['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpeg, jpg'],
            [['providerId'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['providerId' => 'id']],
            [['businessCategoryId'], 'exist', 'skipOnError' => true, 'targetClass' => BusinessCategory::className(), 'targetAttribute' => ['businessCategoryId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'nit' => 'Nit',
            'businessName' => 'Business Name',
            'name' => 'Name',
            'logo' => 'Logo',
            'about' => 'About',
            'address' => 'Address',
            'phone' => 'Phone',
            'cellPhone' => 'Cell Phone',
            'email' => 'Email',
            'cityId' => 'City ID',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'providerId' => 'Provider ID',
            'sort' => 'Sort',
        ];
    }
    
    public function fields() {
    	$fields=parent::fields();
    	$fields['schedule'] = function($model){
    		$date = new \DateTime();
    		/*$sql = "SELECT * FROM ins_provider_schedule WHERE :nDay BETWEEN dayMin AND dayMax AND :hours BETWEEN hourBeg AND hourEnd AND providerId=:provId";
    		$config = Yii::$app->db->createCommand($sql, [":provId"=>$this->id, ':nDay'=>$date->format("N"), ':hours'=>$date->format("H:i:s")])->queryOne();*/
    		$sql = "SELECT * FROM ins_provider_schedule WHERE :nDay BETWEEN dayMin AND dayMax AND providerId=:provId";
    		$config = Yii::$app->db->createCommand($sql, [":provId"=>$this->id, ':nDay'=>$date->format("N")])->queryOne();
    		$config["open"] = false;
    		if(isset($config["status"])){
    			$timeIn = $date->createFromFormat("Y-m-d H:i:s", $date->format("Y-m-d")." ".$config["hourBeg"]);
    			$timeOut = $date->createFromFormat("Y-m-d H:i:s", $date->format("Y-m-d")." ".$config["hourEnd"]);
    			//$config["text1"] = $date->format("H:i:s").">=".$timeIn->format("H:i:s")." && ".$date->format("H:i:s")."<=".$timeOut->format("H:i:s");
    			if($date->format("H:i:s")>=$timeIn->format("H:i:s") && $date->format("H:i:s")<=$timeOut->format("H:i:s") && $config["status"]==1)
    				$config["open"] = true;
    		//print_r($config);
    		}
    		return $config;
    	};
    	//unset($fields['id']);
    	return $fields;
    }
    
    public function extraFields() {
    	return [ 'cities' ];
    }

    /**
     * Gets query for [[InsHascomissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHascomissions()
    {
        return $this->hasMany(Hascomission::className(), ['providderId' => 'id']);
    }

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'providerId']);
    }
    
    public function getCities()
    {
    	return $this->hasOne(Cities::className(), ['id' => 'cityId'])
    	->alias('c')
    	->select('c.*, s.name nameState, s.latitud, s.longitud')
    	//->from('ins_product_attribute pa')
    	->innerJoin('plc_states s', 's.id=c.stateId')
    	->asArray()
    	->all();
    }

    /**
     * Gets query for [[Providers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProviders()
    {
        return $this->hasMany(Provider::className(), ['providerId' => 'id']);
    }

    /**
     * Gets query for [[InsProviderproducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsProviderproducts()
    {
        return $this->hasMany(ProviderProduct::className(), ['providerId' => 'id']);
    }

    /**
     * Gets query for [[InsProviderusers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInsProviderusers()
    {
        return $this->hasMany(ProviderUser::className(), ['providerId' => 'id']);
    }
    
    public function saveUpload(){
    	$file = \yii\web\UploadedFile::getInstanceByName ( 'logo' );
    	if($file){
    		$this->logo = date("Ymd_His") . '.' . $file->extension;
    		//$imageDir = Yii::getAlias ( '@media' );
    		//$file->saveAs ( $imageDir . '/providers/' . $this->logo );
    	}
    	/*$fileNameNow = '';
    	if($this->imageFile){
    		//$ext = $this->imageFile->getExtension();
    		//$this->logo = date("Ymd_His") . '.' . $this->imageFile->extension;
    		print_r($this->imageFile->extension);
    		print 'No file9'; exit();
    	}*/
    	
    	if ($this->save()) {
    		if($file){
    			$file->saveAs('@media/providers/' . $this->logo);
    		}
    		return $this;
		} else {
			return $this;
		}
	}
}
