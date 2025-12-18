<?php

use App\Http\Controllers\BobotPerLevelController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('vw_login');
});

Route::group(['middleware' => ['web']], function () {
    Route::get('dashboard', [ViewController::class, 'home']);
    Route::get('karyawan', [ViewController::class, 'pergawai']);
    Route::get('bobot', [ViewController::class, 'level']);
    Route::get('divisi', [ViewController::class, 'devisi']);
    Route::get('penilaian', [ViewController::class, 'nilai']);
    Route::get('periode', [ViewController::class, 'tahun']);
    Route::get('user', [ViewController::class, 'pengguna']);
    Route::get('profile', [ViewController::class, 'profile']);
    Route::get('statistik', [ViewController::class, 'statistik']);
    Route::get('/export-penilaian', [PenilaianController::class, 'format']);
    Route::get('/export-karyawan', [KaryawanController::class, 'format']);
    Route::get('/export-bobot', [BobotPerLevelController::class, 'format']);
    Route::get('/login/{data}', [UserController::class, 'login_ah']);
    Route::get('logout', function () {
        Session::flush();
        return redirect('/');
    });
});