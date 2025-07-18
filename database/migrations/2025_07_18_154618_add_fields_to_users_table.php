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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->nullable()->unique()->after('id'); // NIP/ID pegawai
            $table->string('phone')->nullable()->after('email'); // Nomor telepon
            $table->string('gender')->nullable()->after('phone'); // Jenis kelamin
            $table->date('birth_date')->nullable()->after('gender'); // Tanggal lahir
            $table->text('address')->nullable()->after('birth_date'); // Alamat
            $table->string('photo')->nullable()->after('address'); // Foto profile
            $table->boolean('is_active')->default(true)->after('photo'); // Status aktif
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_id',
                'phone',
                'gender',
                'birth_date',
                'address',
                'photo',
                'is_active'
            ]);
        });
    }
};
