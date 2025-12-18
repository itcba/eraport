<?php

namespace App\Http\Controllers;

use App\Exports\PenilaianExport;
use App\Models\ModelBobotPerLevel;
use App\Models\ModelKaryawan;
use App\Models\ModelPenilaian;
use App\Models\ModelPeriode;
use App\Models\ModelPesertaPeriode;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;

class PenilaianController extends Controller
{
    public $penilaian;
    public $periode;
    public $peserta;

    function __construct()
    {
        $this->penilaian = new ModelPenilaian();
        $this->periode = new ModelPeriode();
        $this->peserta = new ModelPesertaPeriode();
    }

    public function index()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                $jabatan = Session::get('jabatan');
                $id_kepala = Session::get('id');

                $query = DB::table('model_penilaians')
                    ->join('model_karyawans', 'model_penilaians.id_karyawan', '=', 'model_karyawans.id')
                    ->join('model_bobot_per_levels', 'model_karyawans.level', '=', 'model_bobot_per_levels.id')
                    ->join('model_devisis', 'model_karyawans.devisi', '=', 'model_devisis.id')
                    ->select('model_penilaians.*', 'model_karyawans.name_karyawan as nama', 'model_bobot_per_levels.level as level', 'model_devisis.name_devisi as divisi')
                    ->orderByRaw("CONCAT(model_penilaians.tahun, '-', model_penilaians.bulan) ASC");

                if ($jabatan == '1') {
                    $data = $query->where('model_karyawans.id_kepala', $id_kepala)->get();
                } else if ($jabatan == '2' || $jabatan == '5') {
                    $data = $query->get();
                } else {
                    $data = collect();
                }

                return response()->json([
                    'success' => true,
                    'data' => $data,
                ], 200);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
    }

    public function filter(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                $jabatan = Session::get('jabatan');
                $id_kepala = Session::get('id');

                $query = DB::table('model_penilaians')
                ->join('model_karyawans', 'model_penilaians.id_karyawan', '=', 'model_karyawans.id')
                ->join('model_bobot_per_levels', 'model_karyawans.level', '=', 'model_bobot_per_levels.id')
                ->join('model_devisis', 'model_karyawans.devisi', '=', 'model_devisis.id')
                ->select('model_penilaians.*', 'model_karyawans.name_karyawan as nama', 'model_bobot_per_levels.level as level', 'model_devisis.name_devisi as divisi');

                if ($request->tahun) {
                    $query->where('model_penilaians.tahun', $request->tahun);
                }

                if ($request->bulan) {
                    $query->where('model_penilaians.bulan', $request->bulan);
                }
                
                if ($jabatan == '1') {
                    $data = $query->where('model_karyawans.id_kepala', $id_kepala)->get();
                } else if ($jabatan == '2' || $jabatan == '5') {
                    $data = $query->get();
                } else {
                    $data = collect();
                }

                return response()->json([
                    'success' => true,
                    'data' => $data,
                ], 200);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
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
                $data = DB::table('model_karyawans')
                    ->join('model_devisis', 'model_karyawans.devisi', '=', 'model_devisis.id')
                    ->join('model_bobot_per_levels', 'model_karyawans.level', '=', 'model_bobot_per_levels.id')
                    ->where('id_kepala', Session::get('id'))
                    ->select('model_karyawans.id as id_karyawan', 'model_bobot_per_levels.id as id_level', 'model_karyawans.name_karyawan', 'model_devisis.name_devisi', 'model_bobot_per_levels.level')
                    ->get();

                // $data = ModelKaryawan::where('id_kepala', Session::get('id'))->get();
                return Excel::download(new PenilaianExport($data), 'Format Penilaian Karyawan.xlsx');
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
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Kembali.",
                ], 200);
            } else {
                $karyawan = ModelKaryawan::find($request->karyawan);
                $level = ModelBobotPerLevel::where('id', $karyawan->level)->first();

                /* RUMUS KEHADIRAN */
                $sakit = $request->sakit * $level->sakit;
                $terlambat = $request->terlambat * $level->terlambat;
                $izin = $request->izin * $level->izin;
                $alfa = $request->alfa * $level->alfa;
                $bobotKehadiran = $level->bobot_kehadiran / 100;
                $nilaiKehadiran = $level->bobot_kehadiran - ($bobotKehadiran * ($sakit + $terlambat + $izin + $alfa));

                /* RUMUS KEDISIPLINAN */
                $sp1 = $request->sp1 * $level->sp1;
                $sp2 = $request->sp2 * $level->sp2;
                $sp3 = $request->sp3 * $level->sp3;
                $bobotKedisiplinan = $level->bobot_kedisiplinan / 100;
                $nilaiKedisiplinan = $level->bobot_kedisiplinan - ($bobotKedisiplinan * ($sp1 + $sp2 + $sp3));

                /* RUMUS KOMPETENSI */
                $elearning = ($level->elearning / 100) * $request->elearning;
                $training = ($level->implementasi / 100) * $request->implementasi;
                $konten = ($level->konten / 100) * $request->konten;
                $bobotKompetensi = $level->bobot_kompetensi / 100;
                $nilaiKompetensi = $bobotKompetensi * ($elearning + $training + $konten);

                /* RUMUS KPI */
                $pemenuhan = $request->targetProduksi * ($level->pemenuhan_target_produksi / 100);
                $plan = $request->planVsReal * ($level->plan_vs_real_value_stock_nok / 100);
                $komplain = $request->komplain * ($level->komplain / 100);
                $ketepatanWaktu = $request->temuanAudit * ($level->ketepatan_waktu_dan_temuan_audit_closing / 100);
                $yield = $request->yieldProduksi * ($level->yield_produk_finish_good / 100);
                $biaya = $request->biayaRp * ($level->biaya_rp_per_kg / 100);
                $nilai5r = $request->nilai5R * ($level->nilai5r / 100);
                $bobot_kpi = $level->bobot_kpi / 100;
                $nilaiKpi = $bobot_kpi * ($pemenuhan + $plan + $komplain + $ketepatanWaktu + $yield + $biaya + $nilai5r);

                /* RUMUS Nilai */
                $nilai = ($nilaiKpi + ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi)) / 2;

                /* RUMUS Nilai Akhir */
                $p_kinerja = 15 / 100;
                $p_akhir = 85 / 100;
                $nilaiAkhir = ($request->kinerja * $p_kinerja) + ($nilai * $p_akhir);

                if (Session::get('jabatan') == '1' || Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $nilai = [
                        'id_karyawan' => $request->karyawan,
                        'sakit' => $request->sakit,
                        'terlambat' => $request->terlambat,
                        'izin' => $request->izin,
                        'alfa' => $request->alfa,
                        'nilai_kehadiran' => $nilaiKehadiran,
                        'sp1' => $request->sp1,
                        'sp2' => $request->sp2,
                        'sp3' => $request->sp3,
                        'nilai_kedisiplinan' => $nilaiKedisiplinan,
                        'elearning' => $request->elearning,
                        'training' => $request->implementasi,
                        'konten' => $request->konten,
                        'nilai_kompetensi' => $nilaiKompetensi,
                        'nilai3k' => ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi),
                        'target_produksi' => $request->targetProduksi,
                        'komplain' => $request->komplain,
                        'value_stock_nok' => $request->planVsReal,
                        'closing_oracle' => $request->temuanAudit,
                        'yield' => $request->yieldProduksi,
                        'rp_per_kg' => $request->biayaRp,
                        'nilai5r' => $request->nilai5R,
                        'nilai_kpi' => $nilaiKpi,
                        'nilai' => $nilai,
                        'kinerja' => '0',
                        'nilai_akhir' => $nilaiAkhir,
                        'keterangan' => $request->keterangan,
                        'bulan' => Session::get('bulan'),
                        'tahun' => Session::get('tahun')
                    ];

                    $this->penilaian::create($nilai);
                } else {
                    return response()->json([
                        'success' => false,
                        'data' => "Silahkan Login Kembali.",
                    ], 200);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data Berhasil Disimpan'
                ], 201);
            }
        } else {
            return response()->json([
                'success' => false,
                'data' => "Silahkan Login Dahulu.",
            ], 200);
        }
    }

    public function store_data(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Kembali.",
                ], 200);
            } else {
                $path = $request->file;
                if (Session::get('jabatan') == '1' || Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $data = Excel::toArray(new class implements ToArray {
                        public function array(array $array)
                        {
                            return $array[0];
                        }
                    }, $path);

                    foreach (array_slice($data[0], 1) as $sheet) {
                        if ($sheet[1] != '') {
                            $karyawan = ModelKaryawan::find($sheet[1]);
                            $level = ModelBobotPerLevel::where('id', $sheet[2])->first();

                            /* RUMUS KEHADIRAN */
                            $sakit = (float)$sheet[6] * $level->sakit;
                            $terlambat = (float)$sheet[7] * $level->terlambat;
                            $izin = (float)$sheet[8] * $level->izin;
                            $alfa = (float)$sheet[9] * $level->alfa;
                            $bobotKehadiran = $level->bobot_kehadiran / 100;
                            $nilaiKehadiran = $level->bobot_kehadiran - ($bobotKehadiran * ($sakit + $terlambat + $izin + $alfa));

                            /* RUMUS KEDISIPLINAN */
                            $sp1 = (float)$sheet[10] * $level->sp1;
                            $sp2 = (float)$sheet[11] * $level->sp2;
                            $sp3 = (float)$sheet[12] * $level->sp3;
                            $bobotKedisiplinan = $level->bobot_kedisiplinan / 100;
                            $nilaiKedisiplinan = $level->bobot_kedisiplinan - ($bobotKedisiplinan * ($sp1 + $sp2 + $sp3));

                            /* RUMUS KOMPETENSI */
                            $elearning = ($level->elearning / 100) * (float)str_replace('%', '', $sheet[13]);
                            $training = ($level->implementasi / 100) * (float)str_replace('%', '', $sheet[14]);
                            $konten = ($level->konten / 100) * (float)str_replace('%', '', $sheet[15]);
                            $bobotKompetensi = $level->bobot_kompetensi / 100;
                            $nilaiKompetensi = $bobotKompetensi * ($elearning + $training + $konten);

                            /* RUMUS KPI */
                            $pemenuhan = (float)str_replace('%', '', $sheet[16]) * ($level->pemenuhan_target_produksi / 100);
                            $plan = (float)str_replace('%', '', $sheet[18]) * ($level->plan_vs_real_value_stock_nok / 100);
                            $komplain = (float)str_replace('%', '', $sheet[17]) * ($level->komplain / 100);
                            $ketepatanWaktu = (float)str_replace('%', '', $sheet[19]) * ($level->ketepatan_waktu_dan_temuan_audit_closing / 100);
                            $yield = (float)str_replace('%', '', $sheet[20]) * ($level->yield_produk_finish_good / 100);
                            $biaya = (float)str_replace('%', '', $sheet[21]) * ($level->biaya_rp_per_kg / 100);
                            $nilai5r = (float)str_replace('%', '', $sheet[22]) * ($level->nilai5r / 100);
                            $bobot_kpi = $level->bobot_kpi / 100;
                            $nilaiKpi = $bobot_kpi * ($pemenuhan + $plan + $komplain + $ketepatanWaktu + $yield + $biaya + $nilai5r);

                            /* RUMUS Nilai */
                            $nilai = ($nilaiKpi + ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi)) / 2;

                            /* RUMUS Nilai Akhir */
                            $p_kinerja = 15 / 100;
                            $p_akhir = 85 / 100;
                            $nilaiAkhir = ((float)str_replace('%', '', $sheet[23]) * $p_kinerja) + ($nilai * $p_akhir);

                            $this->penilaian::create([
                                'id_karyawan' => str_replace('%', '', $sheet[1]),
                                'sakit' => str_replace('%', '', $sheet[6]),
                                'terlambat' => str_replace('%', '', $sheet[7]),
                                'izin' => str_replace('%', '', $sheet[8]),
                                'alfa' => str_replace('%', '', $sheet[9]),
                                'nilai_kehadiran' => $nilaiKehadiran,
                                'sp1' => str_replace('%', '', $sheet[10]),
                                'sp2' => str_replace('%', '', $sheet[11]),
                                'sp3' => str_replace('%', '', $sheet[12]),
                                'nilai_kedisiplinan' => $nilaiKedisiplinan,
                                'elearning' => str_replace('%', '', $sheet[13]),
                                'training' => str_replace('%', '', $sheet[14]),
                                'konten' => str_replace('%', '', $sheet[15]),
                                'nilai_kompetensi' => $nilaiKompetensi,
                                'nilai3k' => ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi),
                                'target_produksi' => str_replace('%', '', $sheet[16]),
                                'komplain' => str_replace('%', '', $sheet[17]),
                                'value_stock_nok' => str_replace('%', '', $sheet[18]),
                                'closing_oracle' => str_replace('%', '', $sheet[19]),
                                'yield' => str_replace('%', '', $sheet[20]),
                                'rp_per_kg' => str_replace('%', '', $sheet[21]),
                                'nilai5r' => str_replace('%', '', $sheet[22]),
                                'nilai_kpi' => $nilaiKpi,
                                'nilai' => $nilai,
                                'kinerja' => str_replace('%', '', $sheet[23]),
                                'nilai_akhir' => $nilaiAkhir,
                                'keterangan' => "",
                                'bulan' => Session::get('bulan'),
                                'tahun' => Session::get('tahun')
                            ]);
                        }
                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'data' => "Silahkan Login Kembali.",
                    ], 200);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data Berhasil Disimpan'
                ], 201);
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
        $record = $this->penilaian::find($request->id);

        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Kembali.",
                ], 200);
            } else {
                if (!$record) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data not found!',
                    ], 404);
                }

                $karyawan = ModelKaryawan::find($request->karyawan);
                $level = ModelBobotPerLevel::where('id', $karyawan->level)->first();

                /* RUMUS KEHADIRAN */
                $sakit = $request->sakit * $level->sakit;
                $terlambat = $request->terlambat * $level->terlambat;
                $izin = $request->izin * $level->izin;
                $alfa = $request->alfa * $level->alfa;
                $bobotKehadiran = $level->bobot_kehadiran / 100;
                $nilaiKehadiran = $level->bobot_kehadiran - ($bobotKehadiran * ($sakit + $terlambat + $izin + $alfa));

                /* RUMUS KEDISIPLINAN */
                $sp1 = $request->sp1 * $level->sp1;
                $sp2 = $request->sp2 * $level->sp2;
                $sp3 = $request->sp3 * $level->sp3;
                $bobotKedisiplinan = $level->bobot_kedisiplinan / 100;
                $nilaiKedisiplinan = $level->bobot_kedisiplinan - ($bobotKedisiplinan * ($sp1 + $sp2 + $sp3));

                /* RUMUS KOMPETENSI */
                $elearning = ($level->elearning / 100) * $request->elearning;
                $training = ($level->implementasi / 100) * $request->implementasi;
                $konten = ($level->konten / 100) * $request->konten;
                $bobotKompetensi = $level->bobot_kompetensi / 100;
                $nilaiKompetensi = $bobotKompetensi * ($elearning + $training + $konten);

                /* RUMUS KPI */
                $pemenuhan = $request->targetProduksi * ($level->pemenuhan_target_produksi / 100);
                $plan = $request->planVsReal * ($level->plan_vs_real_value_stock_nok / 100);
                $komplain = $request->komplain * ($level->komplain / 100);
                $ketepatanWaktu = $request->temuanAudit * ($level->ketepatan_waktu_dan_temuan_audit_closing / 100);
                $yield = $request->yieldProduksi * ($level->yield_produk_finish_good / 100);
                $biaya = $request->biayaRp * ($level->biaya_rp_per_kg / 100);
                $nilai5r = $request->nilai5R * ($level->nilai5r / 100);
                $bobot_kpi = $level->bobot_kpi / 100;
                $nilaiKpi = $bobot_kpi * ($pemenuhan + $plan + $komplain + $ketepatanWaktu + $yield + $biaya + $nilai5r);

                /* RUMUS Nilai */
                $nilai = ($nilaiKpi + ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi)) / 2;

                /* RUMUS Nilai Akhir */
                $p_kinerja = 15 / 100;
                $p_akhir = 85 / 100;
                $nilaiAkhir = ($request->kinerja * $p_kinerja) + ($nilai * $p_akhir);

                if (Session::get('jabatan') == '1' || Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $record->update([
                        'id_karyawan' => $request->karyawan,
                        'sakit' => $request->sakit,
                        'terlambat' => $request->terlambat,
                        'izin' => $request->izin,
                        'alfa' => $request->alfa,
                        'nilai_kehadiran' => $nilaiKehadiran,
                        'sp1' => $request->sp1,
                        'sp2' => $request->sp2,
                        'sp3' => $request->sp3,
                        'nilai_kedisiplinan' => $nilaiKedisiplinan,
                        'elearning' => $request->elearning,
                        'training' => $request->implementasi,
                        'konten' => $request->konten,
                        'nilai_kompetensi' => $nilaiKompetensi,
                        'nilai3k' => ($nilaiKehadiran + $nilaiKedisiplinan + $nilaiKompetensi),
                        'target_produksi' => $request->targetProduksi,
                        'komplain' => $request->komplain,
                        'value_stock_nok' => $request->planVsReal,
                        'closing_oracle' => $request->temuanAudit,
                        'yield' => $request->yieldProduksi,
                        'rp_per_kg' => $request->biayaRp,
                        'nilai5r' => $request->nilai5R,
                        'nilai_kpi' => $nilaiKpi,
                        'nilai' => $nilai,
                        'kinerja' => '0',
                        'nilai_akhir' => $nilaiAkhir,
                        'keterangan' => $request->keterangan
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'data' => "Silahkan Login Kembali.",
                    ], 200);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data Berhasil Diupdate'
                ], 201);
            }
        } else {
            return response()->json([
                'success' => false,
                'data' => "Silahkan Login Dahulu.",
            ], 200);
        }
    }

    public function destroy(Request $request)
    {
        $record = $this->penilaian::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->update([
            'sakit' => '0',
            'terlambat' => '0',
            'izin' => '0',
            'alfa' => '0',
            'nilai_kehadiran' => '0',
            'sp1' => '0',
            'sp2' => '0',
            'sp3' => '0',
            'nilai_kedisiplinan' => '0',
            'elearning' => '0',
            'training' => '0',
            'konten' => '0',
            'nilai_kompetensi' => '0',
            'nilai3k' => '0',
            'target_produksi' => '0',
            'komplain' => '0',
            'value_stock_nok' => '0',
            'closing_oracle' => '0',
            'yield' => '0',
            'rp_per_kg' => '0',
            'nilai5r' => '0',
            'nilai_kpi' => '0',
            'nilai' => '0',
            'kinerja' => '0',
            'nilai_akhir' => '0',
            'keterangan' => '-'
        ]);
        
        // $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Di Reset!',
        ], 200);
    }
}