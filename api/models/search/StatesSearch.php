<?php

namespace api\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\models\States;

/**
 * BillgroupSearch represents the model behind the search form of `backend\models\Billgroup`.
 */
class StatesSearch extends States{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['countryId'], 'integer'],
            [['name', 'abrev'], 'safe'],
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
		$query = States::find();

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
			'countryId' => $this->countryId,
			'flag' => $this->flag,
        ]);

		$query->andFilterWhere(['like', 'name', $this->name])
			//->andFilterWhere(['like', 'name', $this->name])
			->andFilterWhere(['like', 'abrev', $this->abrev]);

		return $dataProvider;
	}
}