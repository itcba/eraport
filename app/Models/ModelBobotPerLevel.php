<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ModelBobotPerLevel extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    protected $fillable = [
        'level',
        'sakit',
        'terlambat',
        'izin',
        'alfa',
        'bobot_kehadiran',
        'sp1',
        'sp2',
        'sp3',
        'bobot_kedisiplinan',
        'elearning',
        'implementasi',
        'konten',
        'bobot_kompetensi',
        'pemenuhan_target_produksi',
        'plan_vs_real_value_stock_nok',
        'komplain',
        'ketepatan_waktu_dan_temuan_audit_closing',
        'yield_produk_finish_good',
        'biaya_rp_per_kg',
        'nilai5r',
        'bobot_kpi',
    ];
}