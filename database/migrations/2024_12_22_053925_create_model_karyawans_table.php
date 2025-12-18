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
        /*
        1. Kepala Devisi
        2. Admin Bos
        3. HRD
        4. Karyawan
        5. Super Admin
        */
        Schema::create('model_karyawans', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('id_kepala');
            $table->string('name_karyawan');
            $table->string('nip_karyawan');
            $table->string('devisi');
            $table->string('level');
            $table->string('jabatan');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_karyawans');
    }
};