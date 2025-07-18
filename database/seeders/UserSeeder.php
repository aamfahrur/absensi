<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@absensi.com',
            'password' => Hash::make('password'),
            'employee_id' => 'ADM001',
            'phone' => '081234567890',
            'gender' => 'L',
            'birth_date' => '1990-01-01',
            'address' => 'Jl. Admin No. 1',
            'is_active' => true,
        ]);

        $admin->assignRole('admin');

        // Create teacher user
        $teacher = User::create([
            'name' => 'Guru Contoh',
            'email' => 'guru@absensi.com',
            'password' => Hash::make('password'),
            'employee_id' => 'GRU001',
            'phone' => '081234567891',
            'gender' => 'P',
            'birth_date' => '1985-05-15',
            'address' => 'Jl. Guru No. 1',
            'is_active' => true,
        ]);

        $teacher->assignRole('guru');
    }
}
