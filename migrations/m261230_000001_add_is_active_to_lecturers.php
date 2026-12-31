<?php

use yii\db\Migration;

class m261230_000001_add_is_active_to_lecturers extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('lecturers', 'is_active', $this->boolean()->notNull()->defaultValue(0));
        $this->update('lecturers', ['is_active' => 1]);
    }

    public function safeDown(): void
    {
        $this->dropColumn('lecturers', 'is_active');
    }
}
