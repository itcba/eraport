<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class BackgroundService
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Session::put('expires_at', time() + 3600);
        $data = DB::table('model_periodes')
            ->where('model_periodes.status', '1')
            ->where('model_periodes.selesai', '=<', Carbon::now())
            ->select('model_periodes.*')
            ->first();

        if ($data) {
            $data->update(['status' => 0]);
            DB::table('model_peserta_periodes')
                ->where('id_periode', $data->id)
                ->update(['status' => 0]);
        }

        if (Session::get('jabatan') == '1') {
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
            } else {
                Session::forget('status');
                Session::forget('bulan');
                Session::forget('tahun');
            }
        }
        
        return $next($request);
    }
}