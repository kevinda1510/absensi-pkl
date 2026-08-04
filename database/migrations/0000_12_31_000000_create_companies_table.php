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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            // Nama perusahaan / tempat PKL
            $table->string('name');

            // Alamat perusahaan
            $table->text('address');

            // Titik koordinat perusahaan
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            // Radius absensi dalam meter
            $table->unsignedInteger('radius_meters')->default(100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};