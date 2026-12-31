<?php

namespace app\models;

use yii\db\ActiveRecord;

/** @property int $id */
class Courses extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'courses';
    }

    public function rules(): array
    {
        return [
            [['study_program_id', 'code', 'name', 'credits'], 'required'],
            [['study_program_id', 'credits'], 'integer', 'min' => 1],
            ['code', 'string', 'max' => 20],
            ['name', 'string', 'max' => 100],
            ['code', 'unique'],
            ['study_program_id', 'exist', 'targetClass' => StudyPrograms::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getStudyProgram(): \yii\db\ActiveQuery
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }
}
