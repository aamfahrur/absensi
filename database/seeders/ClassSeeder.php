<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ClassModel;
use App\Models\User;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacher = User::role('guru')->first();

        $classes = [
            [
                'name' => '10 IPA 1',
                'grade' => '10',
                'major' => 'IPA',
                'room' => 'R101',
                'teacher_id' => $teacher?->id,
                'is_active' => true,
            ],
            [
                'name' => '10 IPA 2',
                'grade' => '10',
                'major' => 'IPA',
                'room' => 'R102',
                'teacher_id' => $teacher?->id,
                'is_active' => true,
            ],
            [
                'name' => '10 IPS 1',
                'grade' => '10',
                'major' => 'IPS',
                'room' => 'R103',
                'teacher_id' => null,
                'is_active' => true,
            ],
            [
                'name' => '11 IPA 1',
                'grade' => '11',
                'major' => 'IPA',
                'room' => 'R201',
                'teacher_id' => null,
                'is_active' => true,
            ],
            [
                'name' => '11 IPS 1',
                'grade' => '11',
                'major' => 'IPS',
                'room' => 'R202',
                'teacher_id' => null,
                'is_active' => true,
            ],
            [
                'name' => '12 IPA 1',
                'grade' => '12',
                'major' => 'IPA',
                'room' => 'R301',
                'teacher_id' => null,
                'is_active' => true,
            ],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }
    }
}
