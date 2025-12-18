<?php

namespace App\Http\Controllers;

use App\Models\ModelDevisi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public $user;
    function __construct()
    {
        $this->user = new User();
    }

    public function index()
    {
        if (Session::get('jabatan') == "2") {
            $data = User::where('jabatan', '<>', 5)->where('status', '=', 1)
                ->get()
                ->map(function ($user) {
                    switch ($user->jabatan) {
                        case 1:
                            $user->jabatan = 'Kepala Devisi';
                            break;
                        case 2:
                            $user->jabatan = 'Administrator';
                            break;
                        case 3:
                            $user->jabatan = 'HRD';
                            break;
                        case 4:
                            $user->jabatan = 'Karyawan';
                            break;
                        case 5:
                            $user->jabatan = 'Super Admin';
                            break;
                        default:
                            $user->jabatan = 'Unknown';
                    }
                    return $user;
                });

            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200);
        } else if (Session::get('jabatan') == "5") {
            $data = User::all()->map(function ($user) {
                switch ($user->jabatan) {
                    case 1:
                        $user->jabatan = 'Kepala Devisi';
                        break;
                    case 2:
                        $user->jabatan = 'Administrator';
                        break;
                    case 3:
                        $user->jabatan = 'HRD';
                        break;
                    case 4:
                        $user->jabatan = 'Karyawan';
                        break;
                    case 5:
                        $user->jabatan = 'Super Admin';
                        break;
                    default:
                        $user->jabatan = 'Unknown';
                }

                return $user;
            });

            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200);
        }
    }

    public function get_user_karyawan()
    {
        if (Session::get('jabatan') == "2" || Session::get('jabatan') == "5") {
            $data = User::where('jabatan', '1')->select('id', 'name_user', 'devisi')->get();
            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200);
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

        $record = $this->user::where('email', $request->username)->first();
        $devisi = $this->user::where('devisi', $request->devisi)->first();
        $m_devisi = new ModelDevisi();
        $name = $m_devisi->where('id', $request->devisi)->first();

        if ($record) {
            return response()->json([
                'success' => false,
                'message' => 'Email ' . $request->username . ' Sudah Ada.'
            ], 201);
        }

        if ($devisi && $request->jabatan == "Kepala Divisi") {
            return response()->json([
                'success' => false,
                'message' => 'Kepala / Ketua Untuk Devisi ' . $name->name_devisi . ' Sudah Ada.'
            ], 201);
        }

        $jabatan = [
            "Kepala Divisi" => "1",
            "Administrator" => "2",
            "HRD" => "3",
            "Karyawan" => "4",
            "Super Admin" => "5"
        ];

        $this->user::create([
            'name_user' => $request->nama,
            'nip' => $request->nip,
            'email' => $request->username,
            'password' => $request->password,
            'devisi' => $request->devisi,
            'jabatan' => $jabatan[$request->jabatan],
            'status' => '1'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data ' . $request->nama . ' Berhasil Disimpan'
        ], 201);
    }

    public function update(Request $request)
    {
        $record = $this->user::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $jabatan = [
            "Kepala Devisi" => "1",
            "Administrator" => "2",
            "HRD" => "3",
            "Karyawan" => "4",
            "Super Admin" => "5"
        ];

        $record->update([
            'name_user' => $request->nama,
            'nip' => $request->nip,
            'email' => $request->username,
            'password' => $request->password,
            'devisi' => $request->devisi,
            'jabatan' => $jabatan[$request->jabatan],
            'status' => $request->status ? $request->status : '1'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data ' . $request->nama . ' updated successfully!',
            'data' => $record,
        ], 200);
    }

    public function destroy(Request $request)
    {
        $record = $this->user::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->update([
            'status' => '0'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data ' . $record->name_karyawan . ' berhasil dihapus!',
        ], 200);
    }

    function main(Request $request)
    {
        $data = $this->user->where('email', $request->username)->where('password', $request->password)->where('status', '1')->first();

        if (!$data) {
            return response([
                "action" => false,
                "message" => "Username atau password Anda Salah"
            ], http_response_code());
        }

        Session::put('id', $data->id);
        Session::put('nama', $data->name_user);
        Session::put('nip', $data->nip);
        Session::put('devisi', $data->devisi);
        Session::put('jabatan', $data->jabatan);
        // Session::put('expires_at', time() + 36000); // 10 Jam
        Session::put('expires_at', time() + 3600); // 1 Jam

        if ($data->jabatan == '1') {
            $cek = DB::table('model_peserta_periodes')
                ->join('model_periodes', 'model_peserta_periodes.id_periode', '=', 'model_periodes.id')
                ->where('model_peserta_periodes.id_kepala', Session::get('id'))
                ->where('model_peserta_periodes.status', '1')
                ->select('model_peserta_periodes.*', 'model_periodes.selesai', 'model_periodes.tahun', 'model_periodes.bulan')
                ->first();

            if ($cek) {
                if (Carbon::parse($cek->selesai)->startOfDay()->gte(Carbon::now())) {
                    Session::put('status', $cek->status);
                    Session::put('bulan', $cek->bulan);
                    Session::put('tahun', $cek->tahun);
                }
            }
        }

        return response([
            "action" => true,
            "message" => "Selamat Anda Berhasil Login."
        ], http_response_code());
    }

    function login_ah($request)
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                $data = $this->user->where('id', $request)->first();

                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    Session::put('id', $data->id);
                    Session::put('nama', $data->name_user);
                    Session::put('nip', $data->nip);
                    Session::put('devisi', $data->devisi);
                    Session::put('jabatan', $data->jabatan);
                    Session::put('expires_at', time() + 3600);

                    if ($data->jabatan == '1') {
                        $cek = DB::table('model_peserta_periodes')
                            ->join('model_periodes', 'model_peserta_periodes.id_periode', '=', 'model_periodes.id')
                            ->where('model_peserta_periodes.id_kepala', Session::get('id'))
                            ->where('model_peserta_periodes.status', '1')
                            ->select('model_peserta_periodes.*', 'model_periodes.selesai', 'model_periodes.tahun', 'model_periodes.bulan')
                            ->first();

                        if ($cek) {
                            if (Carbon::parse($cek->selesai)->startOfDay()->gte(Carbon::now())) {
                                Session::put('status', $cek->status);
                                Session::put('bulan', $cek->bulan);
                                Session::put('tahun', $cek->tahun);
                            }
                        }
                    }

                    return redirect('/dashboard');
                } else return abort(404);
            }
        } else return redirect('/');
    }
}