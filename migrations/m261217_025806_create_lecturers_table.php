<?php

use yii\db\Migration;

class m261217_025806_create_lecturers_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('lecturers', [
            'id' => $this->primaryKey(),
            'study_program_id' => $this->integer()->notNull(),
            'nidn' => $this->string(20)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull()->unique(),
        ]);

        $this->addForeignKey(
            'fk-lecturers-study-program',
            'lecturers',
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
            'fk-lecturers-study-program',
            'lecturers'
        );

        $this->dropTable('lecturers');
    }
}
