<?php

use yii\db\Migration;

class m261217_025756_create_study_programs_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('study_programs', [
            'id' => $this->primaryKey(),
            'code' => $this->string(20)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'degree' => $this->string(20)->notNull(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('study_programs');
    }
}
