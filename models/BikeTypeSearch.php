<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\BikeType;

use Yii;

/**
 * BikeTypeSearch represents the model behind the search form of `app\models\BikeType`.
 */
class BikeTypeSearch extends BikeType
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['type', 'description'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    // public function search($params, $formName = null)
    // {
    //     $query = BikeType::find();

    //     // add conditions that should always apply here

    //     $dataProvider = new ActiveDataProvider([
    //         'query' => $query,
    //     ]);

    //     $this->load($params, $formName);

    //     if (!$this->validate()) {
    //         // uncomment the following line if you do not want to return any records when validation fails
    //         // $query->where('0=1');
    //         return $dataProvider;
    //     }

    //     // grid filtering conditions
    //     $query->andFilterWhere([
    //         'id' => $this->id,
    //     ]);

    //     $query->andFilterWhere(['like', 'type', $this->type])
    //         ->andFilterWhere(['like', 'description', $this->description]);

    //     return $dataProvider;
    // }
    
    public function search($params)
    {
    $query = BikeType::find();

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    $this->load($params);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // // Фильтрация по роли
    // $currentUser = Yii::$app->user->identity;
    // if ($currentUser && !$currentUser->isAdmin()) {
    //     // Обычный пользователь видит только свои заявки
    //     $query->andWhere(['user_id' => $currentUser->id]);
    // }

    $query->andFilterWhere([
        'id' => $this->id,
        'type' => $this->type,
        'description' => $this->description,
    ]);

    return $dataProvider;
    }
}
