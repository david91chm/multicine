<?php

namespace api\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\models\Provider;

/**
 * BillgroupSearch represents the model behind the search form of `backend\models\Billgroup`.
 */
class ProviderSearch extends Provider {
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['code', 'nit', 'phone', 'sort', 'providerId', 'businessCategoryId'], 'integer'],
            [['name', 'code', 'businessName', 'email'], 'safe'],
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function scenarios(){
		// bypass scenarios() implementation in the parent class
		return Model::scenarios();
	}

	/**
	* Creates data provider instance with search query applied
	*
	* @param array $params
	*
	* @return ActiveDataProvider
	*/
    public function search($params){
    	$this->attributes = $params;
    	//return $this->attributes;
		$query = Provider::find();
		$query->alias('t');
		if(\Yii::$app->user->identity->profileId!=1){
			$query->leftJoin('ins_provider_user pu', 'pu.providerId=t.id');
			$query->andWhere(['pu.userId'=>\Yii::$app->user->identity->id]);
		}

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$this->load($params);

		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

		// grid filtering conditions
		$query->andFilterWhere([
			
        ]);

			$query->andFilterWhere([
				'or',
				['like', 'name', trim($this->name)],
				['like', 'description', trim($this->name)],
			])
			//->andFilterWhere(['like', 'name', $this->name])
			->andFilterWhere(['like', 'code', $this->code]);

		return $dataProvider;
	}
	
	public function searchWeb($params){
		$this->attributes = $params;
		//return $this->attributes;
		$query = Provider::find();
		$query->alias('t');
		// add conditions that should always apply here
		
		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);
		
		$this->load($params);
		
		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}
		
		// grid filtering conditions
		$query->andFilterWhere([
			'businessCategoryId'=>$this->businessCategoryId
		]);
		
		$query->andFilterWhere([
			'or',
			['like', 'name', trim($this->name)],
			['like', 'description', trim($this->name)],
		])
		//->andFilterWhere(['like', 'name', $this->name])
		->andFilterWhere(['like', 'code', $this->code]);
		
		return $dataProvider;
	}
}