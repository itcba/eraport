<?php

namespace App\Http\Controllers;

use App\Exports\BobotExport;
use Illuminate\Http\Request;
use App\Models\ModelBobotPerLevel;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class BobotPerLevelController extends Controller
{
    public $bobot;
    function __construct()
    {
        $this->bobot = new ModelBobotPerLevel();
    }

    public function index()
    {
        $data = ModelBobotPerLevel::orderByRaw('CAST(bobot_kehadiran AS UNSIGNED) DESC')->get();
        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function format()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                $data = DB::table('model_bobot_per_levels')
                    ->select('model_bobot_per_levels.*')
                    ->get();

                return Excel::download(new BobotExport($data), 'Data Bobot.xlsx');
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
    }

    public function store(Request $request)
    {
        if ($request->level == '') {
            $path = $request->file;

            $data = Excel::toArray(new class implements ToArray {
                public function array(array $array)
                {
                    return $array[0];
                }
            }, $path);

            foreach (array_slice($data[0], 1) as $sheet) {
                $record = $this->bobot::create([
                    'level' => $sheet[1],
                    'sakit' => $sheet[2],
                    'terlambat' => $sheet[3],
                    'izin' => $sheet[4],
                    'alfa' => $sheet[5],
                    'bobot_kehadiran' => $sheet[6],
                    'sp1' => $sheet[7],
                    'sp2' => $sheet[8],
                    'sp3' => $sheet[9],
                    'bobot_kedisiplinan' => $sheet[10],
                    'elearning' => $sheet[11],
                    'implementasi' => $sheet[12],
                    'konten' => $sheet[13],
                    'bobot_kompetensi' => $sheet[14],
                    'pemenuhan_target_produksi' => $sheet[15],
                    'plan_vs_real_value_stock_nok' => $sheet[16],
                    'komplain' => $sheet[17],
                    'ketepatan_waktu_dan_temuan_audit_closing' => $sheet[18],
                    'yield_produk_finish_good' => $sheet[19],
                    'biaya_rp_per_kg' => $sheet[20],
                    'nilai5r' => $sheet[21],
                    'bobot_kpi' => $sheet[22]
                ]);
            }
        } else {
            $record = $this->bobot::create([
                'level' => $request->level,
                'sakit' => $request->sakit,
                'terlambat' => $request->terlambat,
                'izin' => $request->izin,
                'alfa' => $request->alfa,
                'bobot_kehadiran' => $request->bobotKehadiran,
                'sp1' => $request->sp1,
                'sp2' => $request->sp2,
                'sp3' => $request->sp3,
                'bobot_kedisiplinan' => $request->bobotKedisiplinan,
                'elearning' => $request->elearning,
                'implementasi' => $request->implementasi,
                'konten' => $request->konten,
                'bobot_kompetensi' => $request->bobotKompetensi,
                'pemenuhan_target_produksi' => $request->targetProduksi,
                'plan_vs_real_value_stock_nok' => $request->planVsReal,
                'komplain' => $request->komplain,
                'ketepatan_waktu_dan_temuan_audit_closing' => $request->temuanAudit,
                'yield_produk_finish_good' => $request->yieldProduksi,
                'biaya_rp_per_kg' => $request->biayaRp,
                'nilai5r' => $request->nilai5R,
                'bobot_kpi' => $request->bobotKpi
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan'
        ], 201);
    }

    public function show(Request $request)
    {
        $record = $this->bobot::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $record,
        ], 200);
    }

    public function update(Request $request)
    {
        $record = $this->bobot::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->update([
            'level' => $request->level,
            'sakit' => $request->sakit,
            'terlambat' => $request->terlambat,
            'izin' => $request->izin,
            'alfa' => $request->alfa,
            'bobot_kehadiran' => $request->bobotKehadiran,
            'sp1' => $request->sp1,
            'sp2' => $request->sp2,
            'sp3' => $request->sp3,
            'bobot_kedisiplinan' => $request->bobotKedisiplinan,
            'elearning' => $request->elearning,
            'implementasi' => $request->implementasi,
            'konten' => $request->konten,
            'bobot_kompetensi' => $request->bobotKompetensi,
            'pemenuhan_target_produksi' => $request->targetProduksi,
            'plan_vs_real_value_stock_nok' => $request->planVsReal,
            'komplain' => $request->komplain,
            'ketepatan_waktu_dan_temuan_audit_closing' => $request->temuanAudit,
            'yield_produk_finish_good' => $request->yieldProduksi,
            'biaya_rp_per_kg' => $request->biayaRp,
            'nilai5r' => $request->nilai5R,
            'bobot_kpi' => $request->bobotKpi
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully!',
            'data' => $record,
        ], 200);
    }

    public function destroy(Request $request)
    {
        $record = $this->bobot::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!',
        ], 200);
    }
}