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
        Schema::create('pkl_placements', function (Blueprint $table) {
            $table->id();

            // Siswa yang ditempatkan
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Perusahaan tempat PKL
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            // Mentor dari perusahaan
            $table->foreignId('mentor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Guru pembimbing dari sekolah
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            $table->enum('status', [
                'aktif',
                'selesai',
                'dibatalkan'
            ])->default('aktif');

            $table->timestamps();

            // Satu siswa hanya boleh memiliki satu pemetaan aktif
            $table->unique([
                'student_id',
                'start_date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pkl_placements');
    }
};