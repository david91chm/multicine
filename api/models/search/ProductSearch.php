<?php

namespace api\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use api\models\Product;

/**
 * BillgroupSearch represents the model behind the search form of `backend\models\Billgroup`.
 */
class ProductSearch extends Product{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['categoryId', 'makerId', 'recipe', 'distinguish', 'providerId'], 'integer'],
            [['name', 'code', 'description'], 'safe'],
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
	* @return ActiveDataProvider
	*/
    public function search($params){
		$user = $userId = \Yii::$app->user->identity;
    	$this->attributes = $params;
    	$query = Product::find();
		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);
		$this->load($params);
		if($user->profileId>1){
			$sql = "SELECT providerId FROM ins_provider_user WHERE userId=:userId";
			$providerIds = \Yii::$app->db->createCommand($sql, [':userId'=>$user->id])->queryColumn();
			$query->andFilterWhere(['in', 'providerId', $providerIds]);
		}
		if (!$this->validate()) {
			return $dataProvider;
		}

		$query->andFilterWhere([
			'categoryId' => $this->categoryId,
			'makerId' => $this->makerId,
			'recipe' => $this->recipe,
			'distinguish' => $this->distinguish,
			'status'=>$this->status,
			'providerId'=>$this->providerId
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
    public function findList($params){
    	$this->attributes = $params;
    	$query = Product::find();
		//$query->joinWith(['providerProducts']);
		/*$query->alias('p')
		->select('p.*')
		->addSelect(['pv.logo'])
		->leftJoin('ins_product_provider ppv', 'ppv.productId=p.id')
		->leftJoin('ins_provider pv', 'pv.id=ppv.providerId');*/

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);
		

		$this->load($params);

		if (!$this->validate()) {
			return $dataProvider;
		}

		$query->andFilterWhere([
			'categoryId' => $this->categoryId,
			'makerId' => $this->makerId,
			'recipe' => $this->recipe,
			'distinguish' => $this->distinguish,
			'status'=>1,
			'providerId'=>$this->providerId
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