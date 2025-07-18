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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kelas (e.g., "10 IPA 1", "11 IPS 2")
            $table->string('grade'); // Tingkat kelas (e.g., "10", "11", "12")
            $table->string('major')->nullable(); // Jurusan (e.g., "IPA", "IPS", "Bahasa")
            $table->string('room')->nullable(); // Ruang kelas
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null'); // Wali kelas
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
