<?php

namespace App\Http\Controllers;

use App\Models\ModelKaryawan;
use App\Models\ModelPenilaian;
use App\Models\ModelPeriode;
use App\Models\ModelPesertaPeriode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PeriodeController extends Controller
{
    public $period;
    public $peserta;
    public $user;
    public $nilai;
    function __construct()
    {
        $this->period = new ModelPeriode();
        $this->peserta = new ModelPesertaPeriode();
        $this->user = new User();
        $this->nilai = new ModelPenilaian();
    }

    public function index()
    {
        $data = ModelPeriode::orderByRaw('CAST(tahun AS UNSIGNED) DESC')->orderByRaw('CAST(bulan AS UNSIGNED) DESC')->get();
        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function store(Request $request)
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
                    $cek = $this->period->where('status', '1')->count();
                    $cek2 = $this->period->where('tahun', $request->tahun)->where('bulan', $request->bulan)->count();
                    if ($cek > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Periode Aktif Ditemukan, Non Aktikan Periode Yang Aktif Terlebih Dahulu!'
                        ], 200);
                    }

                    if ($cek2 > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Tahun ' . $request->tahun . ' dan bulan ' . $request->bulan . ' sudah ada di periode!'
                        ], 200);
                    }

                    if (Carbon::parse($request->mulai) >= Carbon::parse($request->selesai)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Waktu tidak valid, karena waktu mulai periode tidak boleh atau sama dengan waktu selesai!'
                        ], 200);
                    }

                    $record = $this->period::create([
                        'tahun' => $request->tahun,
                        'bulan' => $request->bulan,
                        'mulai' => $request->mulai,
                        'selesai' => $request->selesai,
                        'status' => "1"
                    ]);

                    $u = $this->user->where('jabatan', '1')->get();
                    foreach ($u as $i) {
                        $this->peserta::create([
                            'id_kepala' => $i->id,
                            'id_periode' => $record->id,
                            'status' => "1"
                        ]);

                        $p = ModelKaryawan::where('id_kepala', $i->id)->get();
                        foreach ($p as $ia) {
                            if ($ia->status == '1') $this->nilai::create([
                                'id_karyawan' => $ia->id,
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
                                'keterangan' => '-',
                                'bulan' => $request->bulan,
                                'tahun' => $request->tahun
                            ]);
                        }
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Data Berhasil Disimpan'
                    ], 201);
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
                    $data = $this->period->where('id', $request->id)->first();
                    $bulanText = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];

                    if ($data->tahun != $request->tahun || $data->bulan != $request->bulan) {
                        $cek = $this->period->where('tahun', $request->tahun)->where('bulan', $request->bulan)->first();
                        if ($cek) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Data Tahun ' . $request->tahun . ' dan bulan ' . $bulanText[$request->bulan] . ' sudah ada di periode !'
                            ], 200);
                        }

                        $nilai = $this->nilai->where('tahun', $data->tahun)->where('bulan', $data->bulan)->first();
                        if ($nilai) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Silahkan hapus semua data nilai di Tahun ' . $data->tahun . ' dan bulan ' . $bulanText[$data->bulan] . ' !'
                            ], 200);
                        }
                    }

                    if ($request->status == '0') {
                        $data->update([
                            'tahun' => $request->tahun,
                            'bulan' => $request->bulan,
                            'mulai' => $request->mulai,
                            'selesai' => $request->selesai,
                            'status' => '0'
                        ]);

                        return response()->json([
                            'success' => true,
                            'message' => 'Data Periode Berhasil Diupdate'
                        ], 200);
                    } else {
                        $cek2 = $this->period->where('status', '1')->first();
                        if ($cek2) {
                            $data->update([
                                'tahun' => $request->tahun,
                                'bulan' => $request->bulan,
                                'mulai' => $request->mulai,
                                'selesai' => $request->selesai,
                                'status' => '0'
                            ]);

                            $this->peserta->where('id_periode', $request->id)->update(['status' => '0']);

                            return response()->json([
                                'success' => false,
                                'message' => 'Data Periode Berhasil Diupdate dengan status Non-Aktif karena periode tahun ' . $cek2->tahun . ' dan bulan ' . $bulanText[$cek2->bulan] . ' sedang aktif!'
                            ], 200);
                        } else {
                            $data->update([
                                'tahun' => $request->tahun,
                                'bulan' => $request->bulan,
                                'mulai' => $request->mulai,
                                'selesai' => $request->selesai,
                                'status' => '1'
                            ]);

                            $this->peserta->where('id_periode', $request->id)->update(['status' => '1']);
                        }

                        return response()->json([
                            'success' => true,
                            'message' => 'Data Periode Berhasil Diupdate'
                        ], 200);
                    }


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

    public function update_status(Request $request)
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
                    $record = $this->period->find($request->id);

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data periode tidak ditemukan!'
                        ], 200);
                    } else if ($request->status == "1") {
                        $cek = $this->period->where('status', $request->status)->get();
                        if (count($cek) > 0 && $cek[0]->id != $request->id) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Periode Aktif Ditemukan, Non Aktikan Periode Yang Aktif Terlebih Dahulu!'
                            ], 200);
                        }
                    }

                    $record->update(['status' => $request->status]);
                    $this->peserta->where('id_periode', $request->id)->update(['status' => $request->status]);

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

    public function destroy(Request $request)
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
                    $record = $this->period::find($request->id);
                    $peserta = $this->peserta->where('id_periode', $request->id)->get();
                    // $data = $this->nilai->where('tahun', $record->tahun)->where('bulan', $record->bulan)->first();

                    // if ($data) {
                    //     return response()->json([
                    //         'success' => false,
                    //         'message' => 'Sebelum menghapus periode, silahkan hapus semua penilaian diperiode ini!'
                    //     ], 200);
                    // }

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data not found!',
                        ], 200);
                    }

                    if ($record->status) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Periode ini masih aktif, silahkan non-aktifkan periode ini!'
                        ], 200);
                    }

                    $this->nilai->where('tahun', $record->tahun)
                    ->where('bulan', $record->bulan)
                    ->delete();
                    
                    $record->delete();
                    if ($peserta->isNotEmpty()) {
                        foreach ($peserta as $p) {
                            $p->delete();
                        }
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Data berhasil dihapus!',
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