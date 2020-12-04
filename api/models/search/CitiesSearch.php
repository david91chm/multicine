<?php

namespace api\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\models\Cities;

/**
 * BillgroupSearch represents the model behind the search form of `backend\models\Billgroup`.
 */
class CitiesSearch extends Cities{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['stateId', 'countryId', 'flag'], 'integer'],
            [['name'], 'safe'],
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
		$query = Cities::find();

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
			'stateId' => $this->stateId,
			'countryId' => $this->countryId,
			'flag' => $this->flag
        ]);

			$query->andFilterWhere(['like', 'name', $this->name]);

		return $dataProvider;
	}
}