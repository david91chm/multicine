<?php

namespace api\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "ins_files".
 *
 * @property int $id
 * @property string $fileName
 * @property string|null $fileLabel
 * @property string|null $fileUrl
 * @property int $typeFile
 */
class Files extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
	public $file;
    public static function tableName(){
        return 'ins_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fileName', 'typeFile'], 'required'],
            //[['typeFile'], 'integer'],
            [['fileName'], 'string', 'max' => 50],
        	[['typeFile'], 'string', 'max' => 30],
            [['fileLabel'], 'string', 'max' => 100],
            [['fileUrl'], 'string', 'max' => 200],
        	[['file'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpeg, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fileName' => 'File Name',
            'fileLabel' => 'File Label',
            'fileUrl' => 'File Url',
            'typeFile' => 'Type File',
        ];
    }
    
    public function upload(){
    	$file = UploadedFile::getInstancesByName('fileName');
    	$this->file = $file[0];
    	if($this->file){
    		$this->fileLabel = $this->fileLabel?$this->fileLabel:$this->file->baseName;
    		$this->typeFile = $this->file->type;
    		$this->fileName = $this->file->extension."_".time().".".$this->file->extension;
    		$this->fileUrl = Yii::$app->urlMedia->createAbsoluteUrl('')."products/".$this->fileName;
    		//print_r($this->file->type);
    		//print_r($this->file);
    		//$file->extension;
    		//$this->validate();
    		//return false;
    	}
    	if ($this->save()) {
    		$this->file->saveAs(Yii::getAlias('@media').'/products/' . $this->fileName);
    		return $this;
    	} else {
    		//print_r($this->getErrors());
    		return $this->getErrors();
    	}
    }
}
