<?php

namespace app\tests\Unit\Models;

use app\models\Lecturers;

final class LecturersStatusTest extends \Codeception\Test\Unit
{
    public function testNewLecturerDefaultsToInactiveAndRejectsUnknownStatus(): void
    {
        $model = new class extends Lecturers {
            public function attributes(): array
            {
                return ['is_active'];
            }
        };

        $this->assertTrue($model->validate(['is_active']));
        $this->assertSame(0, $model->is_active);

        $model->is_active = 2;
        $this->assertFalse($model->validate(['is_active']));
    }
}
