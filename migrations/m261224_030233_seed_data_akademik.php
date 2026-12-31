<?php

use yii\db\Migration;
use yii\db\Query;

class m261224_030233_seed_data_akademik extends Migration
{
    public function safeUp()
    {
        $programs = [
            'DMO-IF' => 'Rekayasa Keamanan Siber',
            'DMO-SD' => 'Kecerdasan Buatan Dan Robotik',
            'DMO-SI' => 'Science Data Terapan',
        ];

        $programIds = [];
        foreach ($programs as $code => $name) {
            $programIds[$code] = $this->insertIfMissing('study_programs', 'code', [
                'code' => $code,
                'name' => $name,
                'degree' => 'S1',
            ]);
        }

        $lecturers = [
            ['DMO-IF', '9900000101', 'Raka Pratama'],
            ['DMO-SI', '9900000102', 'Nadia Maheswari'],
            ['DMO-SD', '9900000103', 'Dimas Wicaksono'],
            ['DMO-IF', '9900000104', 'Zeremi own'],
        ];

        foreach ($lecturers as [$program, $nidn, $name]) {
            $this->insertIfMissing('lecturers', 'nidn', [
                'study_program_id' => $programIds[$program],
                'nidn' => $nidn,
                'name' => $name,
                'email' => "dosen.$nidn@example.test",
            ]);
        }

        $students = [
            ['DMO-IF', '990260001', 'Alya Ramadhani'],
            ['DMO-IF', '990260002', 'Bagas Saputra'],
            ['DMO-SI', '990260003', 'Citra Maharani'],
            ['DMO-SI', '990260004', 'Fajar Nugraha'],
            ['DMO-SD', '990260005', 'Intan Salsabila'],
            ['DMO-SD', '990260006', 'Rizky Kurniawan'],
        ];

        foreach ($students as [$program, $nim, $name]) {
            $this->insertIfMissing('students', 'nim', [
                'study_program_id' => $programIds[$program],
                'nim' => $nim,
                'name' => $name,
                'email' => "mahasiswa.$nim@example.test",
            ]);
        }

        $courses = [
            ['DMO-IF', 'DMO-IF101', 'Dasar Pemrograman', 3],
            ['DMO-IF', 'DMO-IF102', 'Jaringan Komputer', 3],
            ['DMO-SD', 'DMO-SD101', 'Statistika Dasar', 3],
            ['DMO-SD', 'DMO-SD102', 'Visualisasi Data', 2],
            ['DMO-SI', 'DMO-SI101', 'Basis Data', 3],
            ['DMO-SI', 'DMO-SI102', 'Analisis Sistem Informasi', 3],
        ];

        foreach ($courses as [$program, $code, $name, $credits]) {
            $this->insertIfMissing('courses', 'code', [
                'study_program_id' => $programIds[$program],
                'code' => $code,
                'name' => $name,
                'credits' => $credits,
            ]);
        }
    }

    private function insertIfMissing(string $table, string $key, array $values): int
    {
        $existing = (new Query())
            ->from($table)
            ->where([$key => $values[$key]])
            ->one($this->db);

        if ($existing !== false) {
            foreach ($values as $column => $value) {
                if ((string) $existing[$column] !== (string) $value) {
                    throw new \RuntimeException(
                        "Data $table dengan $key {$values[$key]} sudah ada dengan isi berbeda."
                    );
                }
            }

            return (int) $existing['id'];
        }

        $this->insert($table, $values);
        return (int) $this->db->getLastInsertID();
    }

    public function safeDown()
    {
        echo "Data demo mungkin sudah ada sebelum migration. Hapus manual jika diperlukan.\n";
        return false;
    }
}