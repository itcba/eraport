<?php

namespace App\Http\Controllers;

use App\Models\ModelPeriode;
use App\Models\ModelPesertaPeriode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PeriodePesertaController extends Controller
{
    public $peserta;
    public $periode;
    function __construct()
    {
        $this->peserta = new ModelPesertaPeriode();
        $this->periode = new ModelPeriode();
    }

    public function index()
    {
        $data = $this->peserta->all();
        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function index2(Request $request)
    {
        $data = DB::table('model_peserta_periodes')
            ->join('model_periodes', 'model_periodes.id', '=', 'model_peserta_periodes.id_periode')
            ->join('users', 'users.id', '=', 'model_peserta_periodes.id_kepala')
            ->join('model_devisis', 'model_devisis.id', '=', 'users.devisi')
            ->join('model_karyawans', 'model_karyawans.id_kepala', '=', 'model_peserta_periodes.id_kepala')
            ->join('model_penilaians', 'model_penilaians.id_karyawan', '=', 'model_karyawans.id')
            ->where('id_periode', $request->id)
            // ->where('model_peserta_periodes.id_kepala', 'model_karyawans.id_kepala')
            ->whereColumn('model_periodes.tahun', 'model_penilaians.tahun')
            ->whereColumn('model_periodes.bulan', 'model_penilaians.bulan')
            ->select(
                'model_peserta_periodes.id', 
                'model_peserta_periodes.status', 
                'model_peserta_periodes.id_periode',
                'model_peserta_periodes.id_kepala', 
                'users.name_user', 
                'model_devisis.name_devisi',
                DB::raw('SUM(CASE WHEN model_penilaians.nilai > 0 THEN 1 ELSE 0 END) as sudah'),
                DB::raw('SUM(CASE WHEN model_penilaians.nilai = 0 THEN 1 ELSE 0 END) as belum')
                )
            ->groupBy(
                'model_peserta_periodes.id',
                'model_peserta_periodes.status',
                'model_peserta_periodes.id_periode',
                'model_peserta_periodes.id_kepala',
                'users.name_user',
                'model_devisis.name_devisi'
            )
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function status(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Dahulu.",
                ], 200);
            } else {
                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $record = $this->peserta->find($request->id);

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data peserta periode tidak ditemukan!'
                        ], 200);
                    }

                    if($request->status){
                        $data = $this->periode->where('id', $record->id_periode)->first();
                        if (!$data->status){
                            return response()->json([
                                'success' => false,
                                'message' => 'Sebelum mengaktifkan peserta diperiode ini, silahkan aktifkan periode terlebih dahulu!'
                            ], 200);
                        }
                    }

                    $record->update(['status' => $request->status]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Data Berhasil Disimpan '
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'data' => "Silahkan Login Kembali.",
                    ], 200);
                }
            }
        } else {
            return response()->json([
                'success' => false,
                'data' => "Silahkan Login Dahulu.",
            ], 200);
        }
    }

    public function update(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Dahulu.",
                ], 200);
            } else {
                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $record = $this->peserta->find($request->id);

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data kepala tidak ditemukan!'
                        ], 200);
                    }

                    $record->update(['status' => $request->status]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Data Berhasil Disimpan'
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'data' => "Silahkan Login Kembali.",
                    ], 200);
                }
            }
        } else {
            return response()->json([
                'success' => false,
                'data' => "Silahkan Login Dahulu.",
            ], 200);
        }
    }
}