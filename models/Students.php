<?php

namespace app\models;

use yii\db\ActiveRecord;

/** @property int $id */
class Students extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'students';
    }

    public function rules(): array
    {
        return [
            [['study_program_id', 'nim', 'name', 'email'], 'required'],
            ['study_program_id', 'integer'],
            ['nim', 'string', 'max' => 20],
            [['name', 'email'], 'string', 'max' => 100],
            ['email', 'email'],
            [['nim', 'email'], 'unique'],
            ['study_program_id', 'exist', 'targetClass' => StudyPrograms::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getStudyProgram(): \yii\db\ActiveQuery
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }
}
