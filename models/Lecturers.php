<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lecturers".
 *
 * @property int $id
 * @property int $study_program_id
 * @property string $code
 * @property string $name
 * @property string $email
 * @property string $status
 * @property string|null $created_at
 *
 * @property LecturerStudyPrograms[] $lecturerStudyPrograms
 * @property Schedules[] $schedules
 * @property StudyPrograms $studyProgram
 * @property StudyPrograms[] $studyPrograms
 * @property TeachingAssignments[] $teachingAssignments
 * @property Users $users
 */
class Lecturers extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lecturers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'active'],
            [['study_program_id', 'code', 'name', 'email'], 'required'],
            [['study_program_id'], 'integer'],
            [['status'], 'string'],
            [['code'], 'string', 'max' => 30],
            [['name', 'email'], 'string', 'max' => 150],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['code'], 'unique'],
            [['email'], 'unique'],
            [['study_program_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyPrograms::class, 'targetAttribute' => ['study_program_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_program_id' => 'Study Program ID',
            'code' => 'Code',
            'name' => 'Name',
            'email' => 'Email',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[LecturerStudyPrograms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLecturerStudyPrograms()
    {
        return $this->hasMany(LecturerStudyPrograms::class, ['lecturer_id' => 'id']);
    }

    /**
     * Gets query for [[Schedules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSchedules()
    {
        return $this->hasMany(Schedules::class, ['id' => 'schedule_id'])->viaTable('teaching_assignments', ['lecturer_id' => 'id']);
    }

    /**
     * Gets query for [[StudyProgram]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyProgram()
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }

    /**
     * Gets query for [[StudyPrograms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyPrograms()
    {
        return $this->hasMany(StudyPrograms::class, ['id' => 'study_program_id'])->viaTable('lecturer_study_programs', ['lecturer_id' => 'id']);
    }

    /**
     * Gets query for [[TeachingAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTeachingAssignments()
    {
        return $this->hasMany(TeachingAssignments::class, ['lecturer_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasOne(Users::class, ['lecturer_id' => 'id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_INACTIVE => 'inactive',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatusToActive()
    {
        $this->status = self::STATUS_ACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusInactive()
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function setStatusToInactive()
    {
        $this->status = self::STATUS_INACTIVE;
    }
}
