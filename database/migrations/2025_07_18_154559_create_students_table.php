<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique(); // Nomor Induk Siswa Nasional
            $table->string('student_id')->unique(); // ID siswa internal
            $table->string('name'); // Nama lengkap siswa
            $table->string('gender'); // Jenis kelamin
            $table->date('birth_date'); // Tanggal lahir
            $table->string('phone')->nullable(); // Nomor telepon
            $table->text('address')->nullable(); // Alamat
            $table->string('parent_name')->nullable(); // Nama orang tua
            $table->string('parent_phone')->nullable(); // Nomor telepon orang tua
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade'); // Kelas siswa
            $table->string('barcode')->unique(); // Kode barcode unik
            $table->string('photo')->nullable(); // Foto siswa
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
