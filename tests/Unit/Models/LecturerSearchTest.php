<?php

namespace app\tests\Unit\Models;

use app\models\LecturerSearch;

final class LecturerSearchTest extends \Codeception\Test\Unit
{
    public function testFiltersLecturerFields(): void
    {
        $search = new class extends LecturerSearch {
            public function formName(): string
            {
                return 'LecturerSearch';
            }

            public function attributes(): array
            {
                return ['study_program_id', 'nidn', 'name', 'email'];
            }
        };

        $provider = $search->search(['LecturerSearch' => [
            'study_program_id' => 2,
            'nidn' => '123',
            'name' => 'Ani',
            'email' => '@example.com',
        ]]);

        $this->assertSame(
            ['and', ['study_program_id' => 2], ['like', 'nidn', '123'], ['like', 'name', 'Ani'], ['like', 'email', '@example.com']],
            $provider->query->where,
        );
        $this->assertNotFalse($provider->getPagination());
    }
}
