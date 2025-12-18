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
        Schema::create('model_penilaians', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('id_karyawan');
            $table->string('sakit');
            $table->string('terlambat');
            $table->string('izin');
            $table->string('alfa');
            $table->string('nilai_kehadiran');
            $table->string('sp1');
            $table->string('sp2');
            $table->string('sp3');
            $table->string('nilai_kedisiplinan');
            $table->string('elearning');
            $table->string('training');
            $table->string('konten');
            $table->string('nilai_kompetensi');
            $table->string('nilai3k');
            $table->string('target_produksi');
            $table->string('komplain');
            $table->string('value_stock_nok');
            $table->string('closing_oracle');
            $table->string('yield');
            $table->string('rp_per_kg');
            $table->string('nilai5r');
            $table->string('nilai_kpi');
            $table->string('nilai');
            $table->string('kinerja');
            $table->string('nilai_akhir');
            $table->string('bulan');
            $table->string('tahun');
            $table->string('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_penilaians');
    }
};