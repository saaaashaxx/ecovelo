<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class RentalSearch extends Rental
{
    public function rules()
    {
        return [
            [['id', 'user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Rental::find();

        // Ограничение владельца нельзя обойти параметрами формы поиска.
        $currentUser = Yii::$app->user->identity;
        if ($currentUser && !$currentUser->isAdmin()) {
            $query->andWhere(['user_id' => $currentUser->id]);
        }

        $dataProvider = new ActiveDataProvider(['query' => $query]);
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'bike_id' => $this->bike_id,
            'status_id' => $this->status_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        return $dataProvider;
    }
}
