<?php

namespace App\Http\Controllers;

use App\Models\ModelBobotPerLevel;
use App\Models\ModelDevisi;
use App\Models\ModelKaryawan;
use App\Models\ModelPenilaian;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class ViewController extends Controller
{
    public function profile()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                $devisi = new ModelDevisi();
                $d = $devisi->where('id', Session::get('devisi'))->first();
                $jabatan = "Karyawan";
                if (Session::get('jabatan') == "2") $jabatan = "Administrator";
                else if (Session::get('jabatan') == "5") $jabatan = "Super Admin";
                $m = [
                    'nama' => Session::get('nama'),
                    'nik' => Session::get('nip'),
                    'jabatan' => $jabatan,
                    'devisi' => $d->name_devisi,
                ];
                if (Session::get('jabatan') == '1') {
                    return view('kepala_divisi/vw_profile', $m);
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_profile', $m);
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function home()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '1') {
                    return view('kepala_divisi/vw_dashboard');
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_dashboard');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function pergawai()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '1') {
                    return view('kepala_divisi/vw_karyawan');
                } else if (Session::get('jabatan') == '2') {
                    return view('admin/vw_karyawan');
                } else if (Session::get('jabatan') == '5') {
                    return view('vw_karyawan');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function level()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_bobot');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function devisi()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_devisi');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function nilai()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '1') {
                    $tombol = '<button class="btn btn-primary float-sm-right" type="button" onclick="show()" id="tambah">TAMBAH</button>';

                    return view('kepala_divisi/vw_penilaian', [
                        'hide' => Session::get('status') ? $tombol : '',
                        'status' => Session::get('status'),
                        'tahun' => Session::get('tahun'),
                        'bulan' => Session::get('bulan')
                    ]);
                } else if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_penilaian');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function statistik()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                $m_karyawan = new ModelKaryawan();
                $m_bobot = new ModelBobotPerLevel();
                $m_devisi = new ModelDevisi();
                $m_nilai = new ModelPenilaian();
                $m_user = new User();

                $karyawan = $m_karyawan->count();
                $bobot = $m_bobot->count();
                $devisi = $m_devisi->count();
                $nilai = $m_nilai->count();
                $user = $m_user->count();

                $data = [
                    'karyawan' => $karyawan,
                    'bobot' => $bobot,
                    'devisi' => $devisi,
                    'nilai' => $nilai,
                    'user' => $user
                ];

                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_statistik', $data);
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function tahun()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '2' || Session::get('jabatan') == '5') {
                    return view('vw_periode');
                } else return redirect('/');
            }
        } else return redirect('/');
    }

    public function pengguna()
    {
        if (Session::has('expires_at')) {
            if (time() > Session::get('expires_at')) {
                Session::flush();
                return redirect('/');
            } else {
                if (Session::get('jabatan') == '2') {
                    return view('admin/vw_users');
                } else if (Session::get('jabatan') == '5') {
                    return view('vw_users');
                } else return redirect('/');
            }
        } else return redirect('/');
    }
}