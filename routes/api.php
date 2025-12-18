<?php

use App\Http\Controllers\BobotPerLevelController;
use App\Http\Controllers\DevisiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PeriodePesertaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::group(['middleware' => ['web']], function () {
    Route::get('penilaian', [PenilaianController::class, 'index']);
    Route::post('penilaian', [PenilaianController::class, 'store']);
    Route::post('penilaian_data', [PenilaianController::class, 'store_data']);
    Route::post('penilaian_filter', [PenilaianController::class, 'filter']);
    Route::post('penilaian_update', [PenilaianController::class, 'update']);
    Route::post('penilaian_reset', [PenilaianController::class, 'destroy']);

    Route::get('bobot', [BobotPerLevelController::class, 'index']);
    Route::post('bobot', [BobotPerLevelController::class, 'store']);
    Route::post('bobot_update', [BobotPerLevelController::class, 'update']);
    Route::post('bobot_delete', [BobotPerLevelController::class, 'destroy']);

    Route::get('karyawan', [KaryawanController::class, 'index']);
    Route::post('karyawan', [KaryawanController::class, 'store']);
    Route::post('karyawan_status', [KaryawanController::class, 'status']);
    Route::post('karyawan_update', [KaryawanController::class, 'update']);
    Route::post('karyawan_delete', [KaryawanController::class, 'destroy']);

    Route::get('devisi', [DevisiController::class, 'index']);
    Route::post('devisi', [DevisiController::class, 'store']);
    Route::post('devisi_update', [DevisiController::class, 'update']);
    Route::post('devisi_delete', [DevisiController::class, 'destroy']);

    Route::get('periode', [PeriodeController::class, 'index']);
    Route::post('periode', [PeriodeController::class, 'store']);
    Route::post('periode_status', [PeriodeController::class, 'update_status']);
    Route::post('periode_update', [PeriodeController::class, 'update']);
    Route::post('periode_delete', [PeriodeController::class, 'destroy']);

    Route::get('peserta', [PeriodePesertaController::class, 'index']);
    Route::post('daftar', [PeriodePesertaController::class, 'index2']);
    Route::post('peserta_status', [PeriodePesertaController::class, 'status']);
    Route::post('peserta', [PeriodePesertaController::class, 'update']);

    Route::get('user', [UserController::class, 'index']);
    Route::get('user_karyawan', [UserController::class, 'get_user_karyawan']);
    Route::post('user', [UserController::class, 'store']);
    Route::post('login', [UserController::class, 'main']);
    Route::post('user_update', [UserController::class, 'update']);
    Route::post('user_delete', [UserController::class, 'destroy']);
});