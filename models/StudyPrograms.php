<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "study_programs".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $degree
 *
 * @property Courses[] $courses
 * @property Lecturers[] $lecturers
 * @property Students[] $students
 */
class StudyPrograms extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_programs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'name', 'degree'], 'required'],
            [['code', 'degree'], 'string', 'max' => 20],
            [['name'], 'string', 'max' => 100],
            [['code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'name' => 'Name',
            'degree' => 'Degree',
        ];
    }

    /**
     * Gets query for [[Courses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourses()
    {
        return $this->hasMany(Courses::class, ['study_program_id' => 'id']);
    }

    /**
     * Gets query for [[Lecturers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLecturers()
    {
        return $this->hasMany(Lecturers::class, ['study_program_id' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Students::class, ['study_program_id' => 'id']);
    }

}
