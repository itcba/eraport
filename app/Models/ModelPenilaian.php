<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ModelPenilaian extends Model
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
        'id_karyawan',
        'sakit',
        'terlambat',
        'izin',
        'alfa',
        'nilai_kehadiran',
        'sp1',
        'sp2',
        'sp3',
        'nilai_kedisiplinan',
        'elearning',
        'training',
        'konten',
        'nilai_kompetensi',
        'nilai3k',
        'target_produksi',
        'komplain',
        'value_stock_nok',
        'closing_oracle',
        'yield',
        'rp_per_kg',
        'nilai5r',
        'nilai_kpi',
        'nilai',
        'kinerja',
        'nilai_akhir',
        'bulan',
        'tahun',
        'keterangan'
    ];
}