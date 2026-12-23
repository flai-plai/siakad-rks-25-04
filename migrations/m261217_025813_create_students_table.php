<?php

use yii\db\Migration;

class m261217_025813_create_students_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('students', [
            'id' => $this->primaryKey(),
            'study_program_id' => $this->integer()->notNull(),
            'nim' => $this->string(20)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull()->unique(),
        ]);

        $this->addForeignKey(
            'fk-students-study-program',
            'students',
            'study_program_id',
            'study_programs',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-students-study-program',
            'students'
        );

        $this->dropTable('students');
    }
}
