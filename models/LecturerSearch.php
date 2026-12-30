<?php

namespace app\models;

use yii\data\ActiveDataProvider;

class LecturerSearch extends Lecturers
{
    public function rules(): array
    {
        return [
            [['nidn', 'name', 'email'], 'safe'],
            ['study_program_id', 'integer'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Lecturers::find()->with('studyProgram');
        $dataProvider = new ActiveDataProvider(['query' => $query]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['study_program_id' => $this->study_program_id])
            ->andFilterWhere(['like', 'nidn', $this->nidn])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'email', $this->email]);

        return $dataProvider;
    }
}
