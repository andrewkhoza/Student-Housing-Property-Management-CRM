<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\StudentInfo;

/**
 * StudentInfoSearch represents the model behind the search form of `app\models\StudentInfo`.
 */
class StudentInfoSearch extends StudentInfo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id'], 'integer'],
            [['id_number', 'dob', 'gender', 'phone', 'address', 'institution', 'student_number', 'course', 'year_of_study', 'funding_type', 'bursary_name', 'next_of_kin_name', 'next_of_kin_cell', 'date_created', 'date_updated'], 'safe'],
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
    public function search($params, $formName = null)
    {
        $query = StudentInfo::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'date_created' => $this->date_created,
            'date_updated' => $this->date_updated,
        ]);

        $query->andFilterWhere(['like', 'id_number', $this->id_number])
            ->andFilterWhere(['like', 'dob', $this->dob])
            ->andFilterWhere(['like', 'gender', $this->gender])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'institution', $this->institution])
            ->andFilterWhere(['like', 'student_number', $this->student_number])
            ->andFilterWhere(['like', 'course', $this->course])
            ->andFilterWhere(['like', 'year_of_study', $this->year_of_study])
            ->andFilterWhere(['like', 'funding_type', $this->funding_type])
            ->andFilterWhere(['like', 'bursary_name', $this->bursary_name])
            ->andFilterWhere(['like', 'next_of_kin_name', $this->next_of_kin_name])
            ->andFilterWhere(['like', 'next_of_kin_cell', $this->next_of_kin_cell]);

        return $dataProvider;
    }
}
