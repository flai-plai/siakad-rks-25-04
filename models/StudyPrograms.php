<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "study_programs".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $created_at
 *
 * @property Courses[] $courses
 * @property LecturerStudyPrograms[] $lecturerStudyPrograms
 * @property Lecturers[] $lecturers
 * @property Lecturers[] $lecturers0
 * @property Schedules[] $schedules
 * @property Students[] $students
 * @property UserRoles[] $userRoles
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
            [['code', 'name'], 'required'],
            [['created_at'], 'safe'],
            [['code'], 'string', 'max' => 20],
            [['name'], 'string', 'max' => 150],
            [['code'], 'unique'],
            [['name'], 'unique'],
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
            'created_at' => 'Created At',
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
     * Gets query for [[LecturerStudyPrograms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLecturerStudyPrograms()
    {
        return $this->hasMany(LecturerStudyPrograms::class, ['study_program_id' => 'id']);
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
     * Gets query for [[Lecturers0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLecturers0()
    {
        return $this->hasMany(Lecturers::class, ['id' => 'lecturer_id'])->viaTable('lecturer_study_programs', ['study_program_id' => 'id']);
    }

    /**
     * Gets query for [[Schedules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSchedules()
    {
        return $this->hasMany(Schedules::class, ['study_program_id' => 'id']);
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

    /**
     * Gets query for [[UserRoles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserRoles()
    {
        return $this->hasMany(UserRoles::class, ['study_program_id' => 'id']);
    }

}
