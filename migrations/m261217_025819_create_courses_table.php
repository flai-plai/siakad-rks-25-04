<?php

use yii\db\Migration;

class m261217_025819_create_courses_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('courses', [
            'id' => $this->primaryKey(),
            'study_program_id' => $this->integer()->notNull(),
            'code' => $this->string(20)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'credits' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-courses-study-program',
            'courses',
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
            'fk-courses-study-program',
            'courses'
        );

        $this->dropTable('courses');
    }
}
