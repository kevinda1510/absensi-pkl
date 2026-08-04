<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambahkan role baru terlebih dahulu
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('siswa', 'guru', 'admin', 'hubin', 'mentor')
            NOT NULL DEFAULT 'siswa'
        ");

        // 2. Ubah admin lama menjadi hubin
        DB::table('users')
            ->where('role', 'admin')
            ->update(['role' => 'hubin']);

        // 3. Hapus admin dari enum
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('siswa', 'guru', 'hubin', 'mentor')
            NOT NULL DEFAULT 'siswa'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tambahkan admin kembali ke enum
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('siswa', 'guru', 'admin', 'hubin', 'mentor')
            NOT NULL DEFAULT 'siswa'
        ");

        // Kembalikan hubin menjadi admin
        DB::table('users')
            ->where('role', 'hubin')
            ->update(['role' => 'admin']);

        // Kembalikan enum seperti semula
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('siswa', 'guru', 'admin')
            NOT NULL DEFAULT 'siswa'
        ");
    }
};