<?php

namespace App\Http\Controllers;

use App\Exports\KaryawanExport;
use App\Models\ModelKaryawan;
use App\Models\ModelPenilaian;
use App\Models\ModelPeriode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;

class KaryawanController extends Controller
{
    public $karyawan;
    public $nilai;
    public $period;
    function __construct()
    {
        $this->karyawan = new ModelKaryawan();
        $this->period = new ModelPeriode();
        $this->nilai = new ModelPenilaian();
    }

    public function index()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '5') {
                    $data = ModelKaryawan::orderBy('devisi', 'asc')
                        ->orderBy('name_karyawan', 'asc')
                        ->get();

                    return response()->json([
                        'success' => true,
                        'data' => $data,
                    ], 200);
                } else if (Session::get('jabatan') == '2') {
                    $data = ModelKaryawan::where('status', '1')
                        ->orderBy('devisi', 'asc')
                        ->orderBy('name_karyawan', 'asc')
                        ->get();

                    return response()->json([
                        'success' => true,
                        'data' => $data,
                    ], 200);
                } else if (Session::get('jabatan') == '1') {
                    $data = ModelKaryawan::join('model_devisis', 'model_devisis.id', '=', 'model_karyawans.devisi')
                        ->join('model_bobot_per_levels', 'model_bobot_per_levels.id', '=', 'model_karyawans.level')
                        ->where('id_kepala', Session::get('id'))
                        ->where('status', '1')
                        ->select('model_karyawans.id', 'model_karyawans.name_karyawan', 'model_karyawans.nip_karyawan as nik', 'model_devisis.name_devisi as divisi', 'model_bobot_per_levels.level')
                        ->get();
                    return response()->json([
                        'success' => true,
                        'data' => $data,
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
                    ->where('status', '1');

                if (Session::get('jabatan') == '1') {
                    $data = $data->where('id_kepala', Session::get('id'))
                        ->select('model_karyawans.nip_karyawan', 'model_karyawans.name_karyawan', 'model_devisis.name_devisi', 'model_bobot_per_levels.level')
                        ->get();
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $data = $data->select('model_karyawans.nip_karyawan', 'model_karyawans.name_karyawan', 'model_devisis.name_devisi', 'model_bobot_per_levels.level')
                        ->get();
                }

                return Excel::download(new KaryawanExport($data), 'Data Karyawan.xlsx');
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
        /*
        1. Kepala Devisi
        2. Admin Bos
        3. HRD
        4. Karyawan
        5. Super Admin
        */
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                $active_periods = $this->period
                    ->where('status', '1')
                    ->get()
                    ->toArray();
                if (Session::get('jabatan') == '1') {
                    if ($request->nama == '') {
                        $path = $request->file;

                        $data = Excel::toArray(new class implements ToArray {
                            public function array(array $array)
                            {
                                return $array[0];
                            }
                        }, $path);

                        foreach (array_slice($data[0], 1) as $sheet) {
                            $nikExists = $this->karyawan::where('nip_karyawan', $sheet[2])->exists();

                            if ($nikExists) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Data NIK Sudah ada!',
                                ], 404);
                            }

                            if ($sheet[1] != '') {
                                $simpan = $this->karyawan::create([
                                    'id_kepala' => $request->id,
                                    'name_karyawan' => $sheet[2],
                                    'nip_karyawan' => $sheet[1],
                                    'devisi' => $request->divisi,
                                    'level' => $request->level,
                                    'jabatan' => "4",
                                    'status' => "1"
                                ]);

                                foreach($active_periods as $period) {
                                    $this->nilai::create([
                                        'id_karyawan' => $simpan->id,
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
                                        'bulan' => $period['bulan'],
                                        'tahun' => $period['tahun']
                                    ]);
                                }
                            }
                        }
                    } else {
                        $nikExists = $this->karyawan::where('nip_karyawan', $request->nip)->exists();

                        if ($nikExists) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Data NIK Sudah ada!',
                            ], 404);
                        }

                        $simpan = $this->karyawan::create([
                            'id_kepala' => Session::get('id'),
                            'name_karyawan' => $request->nama,
                            'nip_karyawan' => $request->nip,
                            'devisi' => Session::get('devisi'),
                            'level' => $request->level,
                            'jabatan' => "4",
                            'status' => "1"
                        ]);
                        
                        foreach($active_periods as $period) {
                            $this->nilai::create([
                                'id_karyawan' => $simpan->id,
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
                                'bulan' => $period['bulan'],
                                'tahun' => $period['tahun']
                            ]);

                            
                        }
                    }
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    if ($request->nama == '') {
                        $path = $request->file;

                        $data = Excel::toArray(new class implements ToArray {
                            public function array(array $array)
                            {
                                return $array[0];
                            }
                        }, $path);

                        foreach (array_slice($data[0], 1) as $sheet) {
                            $nikExists = $this->karyawan::where('nip_karyawan', $sheet[2])->exists();

                            if ($nikExists) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Data NIK Sudah ada!',
                                ], 404);
                            }

                            if ($sheet[1] != '') {
                                $simpan = $this->karyawan::create([
                                    'id_kepala' => $request->id,
                                    'name_karyawan' => $sheet[1],
                                    'nip_karyawan' => $sheet[2],
                                    'devisi' => $request->divisi,
                                    'level' => $request->level,
                                    'jabatan' => "4",
                                    'status' => "1"
                                ]);

                                foreach($active_periods as $period) {
                                    $this->nilai::create([
                                        'id_karyawan' => $simpan->id,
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
                                        'bulan' => $period['bulan'],
                                        'tahun' => $period['tahun']
                                    ]);
                                }
                            }
                        }
                    } else {
                        $nikExists = $this->karyawan::where('nip_karyawan', $request->nip)->exists();

                        if ($nikExists) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Data NIK Sudah ada!',
                            ], 404);
                        }

                        $simpan = $this->karyawan::create([
                            'id_kepala' => $request->kepala,
                            'name_karyawan' => $request->nama,
                            'nip_karyawan' => $request->nip,
                            'devisi' => $request->devisi,
                            'level' => $request->level,
                            'jabatan' => "4",
                            'status' => "1"
                        ]);

                        foreach($active_periods as $p) {
                            $this->nilai::create([
                                'id_karyawan' => $simpan->id,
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
                                'bulan' => $p['bulan'],
                                'tahun' => $p['tahun']
                            ]);
                        }
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data ' . $request->nama . ' Berhasil Disimpan'
                ], 201);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
    }

    public function status(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                if (Session::get('jabatan') == '5') {
                    $record = $this->karyawan::find($request->id);

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data not found!',
                        ], 404);
                    }

                    $record->update([
                        'status' => $request->status
                    ]);

                    $data = ($request->status == '1') ? 'Aktif' : 'Tidak Aktif';

                    return response()->json([
                        'success' => true,
                        'message' => 'Data ' . $record->name_karyawan . ' status '  . $data . '!'
                    ], 200);
                }
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
    }

    public function update(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => true,
                    'message' => 'Silahkan Login Kembali.'
                ], 201);
            } else {
                $record = $this->karyawan::find($request->id);

                $nikExists = $this->karyawan::where('nip_karyawan', $request->nip)->exists();

                if ($nikExists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data NIK Sudah ada!',
                    ], 404);
                }

                if (!$record) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data not found!',
                    ], 404);
                }

                if (Session::get('jabatan') == '1') {
                    $record->update([
                        'id_kepala' => Session::get('id'),
                        'name_karyawan' => $request->nama,
                        'nip_karyawan' => $request->nip,
                        'devisi' => Session::get('devisi'),
                        'level' => $request->level,
                        'jabatan' => "4",
                        'status' => $request->status ? $request->status : '1'
                    ]);
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $record->update([
                        'id_kepala' => $request->kepala,
                        'name_karyawan' => $request->nama,
                        'nip_karyawan' => $request->nip,
                        'devisi' => $request->devisi,
                        'level' => $request->level,
                        'jabatan' => "4",
                        'status' => $request->status ? $request->status : '1'
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data ' . $request->nama . ' updated successfully!'
                ], 200);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Silahkan Login Kembali.'
            ], 201);
        }
    }

    public function destroy(Request $request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return response()->json([
                    'success' => false,
                    'data' => "Silahkan Login Kembali.",
                ], 200);
            } else {
                if (Session::get('jabatan') == '1' || Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    $record = $this->karyawan::find($request->id);

                    if (!$record) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data not found!',
                        ], 404);
                    }

                    $record->update([
                        'status' => "0"
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Data ' . $record->name_karyawan . ' deleted successfully!',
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