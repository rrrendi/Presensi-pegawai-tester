<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Izin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        // Presensi hari ini
        $presensi_hari_ini = Presensi::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        // Statistik bulan ini
        $bulan_ini = Carbon::now()->month;
        $tahun_ini = Carbon::now()->year;

        $total_hadir = Presensi::where('pegawai_id', $pegawai->id)
            ->whereMonth('tanggal', $bulan_ini)
            ->whereYear('tanggal', $tahun_ini)
            ->count();

        $total_terlambat = Presensi::where('pegawai_id', $pegawai->id)
            ->whereMonth('tanggal', $bulan_ini)
            ->whereYear('tanggal', $tahun_ini)
            ->where('status', 'terlambat')
            ->count();

        $total_izin = Izin::where('pegawai_id', $pegawai->id)
            ->whereMonth('tanggal_mulai', $bulan_ini)
            ->whereYear('tanggal_mulai', $tahun_ini)
            ->count();

        $izin_pending = Izin::where('pegawai_id', $pegawai->id)
            ->where('status_persetujuan', 'pending')
            ->count();

        // Riwayat presensi 7 hari terakhir
        $riwayat_presensi = Presensi::where('pegawai_id', $pegawai->id)
            ->whereBetween('tanggal', [Carbon::now()->subDays(6), Carbon::today()])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('dashboard.index', compact(
            'presensi_hari_ini',
            'total_hadir',
            'total_terlambat',
            'total_izin',
            'izin_pending',
            'riwayat_presensi'
        ));
    }
}