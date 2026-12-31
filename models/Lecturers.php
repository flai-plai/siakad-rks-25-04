<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $is_active
 */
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
            [['study_program_id', 'is_active'], 'integer'],
            ['is_active', 'default', 'value' => 0],
            ['is_active', 'in', 'range' => [0, 1]],
            ['nidn', 'string', 'max' => 20],
            [['name', 'email'], 'string', 'max' => 100],
            ['email', 'email'],
            [['nidn', 'email'], 'unique'],
            ['study_program_id', 'exist', 'targetClass' => StudyPrograms::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return ['is_active' => 'Status'];
    }

    public function getStudyProgram(): \yii\db\ActiveQuery
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }
}
