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
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('date'); // Tanggal absensi
            $table->time('check_in_time'); // Jam masuk
            $table->enum('status', ['Hadir', 'Terlambat'])->default('Hadir'); // Status absensi
            $table->text('notes')->nullable(); // Catatan tambahan dari guru
            $table->json('device_info')->nullable(); // Informasi device (browser, IP, dll)
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['student_id', 'date']);
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
