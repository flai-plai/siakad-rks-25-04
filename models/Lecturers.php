<?php

namespace app\models;

use yii\db\ActiveRecord;

/** @property int $id */
class Lecturers extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'lecturers';
    }

    public function rules(): array
    {
        return [
            [['study_program_id', 'nidn', 'name', 'email'], 'required'],
            ['study_program_id', 'integer'],
            ['nidn', 'string', 'max' => 20],
            [['name', 'email'], 'string', 'max' => 100],
            ['email', 'email'],
            [['nidn', 'email'], 'unique'],
            ['study_program_id', 'exist', 'targetClass' => StudyPrograms::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getStudyProgram(): \yii\db\ActiveQuery
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }
}
