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
        Schema::create('model_bobot_per_levels', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('level');
            $table->string('sakit');
            $table->string('terlambat');
            $table->string('izin');
            $table->string('alfa');
            $table->string('bobot_kehadiran');
            $table->string('sp1');
            $table->string('sp2');
            $table->string('sp3');
            $table->string('bobot_kedisiplinan');
            $table->string('elearning');
            $table->string('implementasi');
            $table->string('konten');
            $table->string('bobot_kompetensi');
            $table->string('pemenuhan_target_produksi');
            $table->string('plan_vs_real_value_stock_nok');
            $table->string('komplain');
            $table->string('ketepatan_waktu_dan_temuan_audit_closing');
            $table->string('yield_produk_finish_good');
            $table->string('biaya_rp_per_kg');
            $table->string('nilai5r');
            $table->string('bobot_kpi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_bobot_per_levels');
    }
};