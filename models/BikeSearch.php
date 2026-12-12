<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Bike;
use Yii;

/**
 * BikeSearch represents the model behind the search form of `app\models\Bike`.
 */
class BikeSearch extends Bike
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'type_id', 'status_id'], 'integer'],
            [['name', 'image'], 'safe'],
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
    //     $query = Bike::find();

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
    //         'type_id' => $this->type_id,
    //         'status_id' => $this->status_id,
    //     ]);

    //     $query->andFilterWhere(['like', 'name', $this->name])
    //         ->andFilterWhere(['like', 'image', $this->image]);

    //     return $dataProvider;
    // }

    public function search($params)
{
    $query = Bike::find();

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
        'name' => $this->name,
        'type_id' => $this->type_id,
        'status_id' => $this->status_id,
    ]);

    return $dataProvider;
}
}
