<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\ClassModel;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = ClassModel::all();
        
        $students = [
            [
                'nisn' => '0012345678',
                'student_id' => 'STD001',
                'name' => 'Ahmad Rizki Pratama',
                'gender' => 'L',
                'birth_date' => '2007-05-15',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 123, Jakarta',
                'parent_name' => 'Budi Pratama',
                'parent_phone' => '081234567891',
                'class_id' => $classes->first()?->id,
                'is_active' => true,
            ],
            [
                'nisn' => '0012345679',
                'student_id' => 'STD002',
                'name' => 'Siti Nurhaliza',
                'gender' => 'P',
                'birth_date' => '2007-08-20',
                'phone' => '081234567892',
                'address' => 'Jl. Pancasila No. 456, Jakarta',
                'parent_name' => 'Sari Dewi',
                'parent_phone' => '081234567893',
                'class_id' => $classes->first()?->id,
                'is_active' => true,
            ],
            [
                'nisn' => '0012345680',
                'student_id' => 'STD003',
                'name' => 'Muhammad Fajar',
                'gender' => 'L',
                'birth_date' => '2007-03-10',
                'phone' => '081234567894',
                'address' => 'Jl. Garuda No. 789, Jakarta',
                'parent_name' => 'Indra Saputra',
                'parent_phone' => '081234567895',
                'class_id' => $classes->first()?->id,
                'is_active' => true,
            ],
            [
                'nisn' => '0012345681',
                'student_id' => 'STD004',
                'name' => 'Dewi Anggraini',
                'gender' => 'P',
                'birth_date' => '2007-11-25',
                'phone' => '081234567896',
                'address' => 'Jl. Kebon Jeruk No. 321, Jakarta',
                'parent_name' => 'Rina Anggraini',
                'parent_phone' => '081234567897',
                'class_id' => $classes->skip(1)->first()?->id,
                'is_active' => true,
            ],
            [
                'nisn' => '0012345682',
                'student_id' => 'STD005',
                'name' => 'Andi Setiawan',
                'gender' => 'L',
                'birth_date' => '2007-01-30',
                'phone' => '081234567898',
                'address' => 'Jl. Cempaka No. 654, Jakarta',
                'parent_name' => 'Wawan Setiawan',
                'parent_phone' => '081234567899',
                'class_id' => $classes->skip(1)->first()?->id,
                'is_active' => true,
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
