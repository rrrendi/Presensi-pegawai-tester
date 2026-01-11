<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\PengaturanLokasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    public function index()
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $presensi_hari_ini = Presensi::where('pegawai_id', $pegawai->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        $riwayat_presensi = Presensi::where('pegawai_id', $pegawai->id)
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        return view('presensi.index', compact('presensi_hari_ini', 'riwayat_presensi'));
    }

    public function presensiMasuk(Request $request)
    {
        try {
            $request->validate([
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);

            $pegawai = Auth::guard('pegawai')->user();
            
            // Cek apakah sudah presensi masuk hari ini
            $presensi_hari_ini = Presensi::where('pegawai_id', $pegawai->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if ($presensi_hari_ini && $presensi_hari_ini->waktu_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan presensi masuk hari ini pada pukul ' . 
                                Carbon::parse($presensi_hari_ini->waktu_masuk)->format('H:i')
                ], 400);
            }

            // Validasi lokasi
            $validasi_lokasi = $this->validasiLokasi($request->latitude, $request->longitude);
            
            if (!$validasi_lokasi['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda berada di luar jangkauan lokasi kantor! Jarak Anda: ' . 
                                round($validasi_lokasi['jarak']) . ' meter dari kantor.'
                ], 400);
            }

            // Tentukan status (hadir/terlambat)
            $waktu_sekarang = Carbon::now();
            $batas_waktu_masuk = Carbon::today()->setTime(9, 0, 0); // Batas jam 09:00
            $status = $waktu_sekarang->gt($batas_waktu_masuk) ? 'terlambat' : 'hadir';

            // Simpan presensi
            DB::beginTransaction();
            
            $presensi = Presensi::create([
                'pegawai_id' => $pegawai->id,
                'tanggal' => Carbon::today(),
                'waktu_masuk' => $waktu_sekarang->format('H:i:s'),
                'lokasi_masuk' => $validasi_lokasi['nama_lokasi'],
                'latitude_masuk' => $request->latitude,
                'longitude_masuk' => $request->longitude,
                'status' => $status,
            ]);

            DB::commit();

            $pesan = $status === 'terlambat' 
                ? 'Anda terlambat! Presensi masuk dicatat pada pukul ' . $waktu_sekarang->format('H:i')
                : 'Presensi masuk berhasil dicatat pada pukul ' . $waktu_sekarang->format('H:i');

            return response()->json([
                'success' => true,
                'message' => $pesan,
                'data' => [
                    'waktu_masuk' => $waktu_sekarang->format('H:i'),
                    'lokasi' => $validasi_lokasi['nama_lokasi'],
                    'status' => $status
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function presensiKeluar(Request $request)
    {
        try {
            $request->validate([
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);

            $pegawai = Auth::guard('pegawai')->user();
            
            $presensi = Presensi::where('pegawai_id', $pegawai->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if (!$presensi || !$presensi->waktu_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan presensi masuk hari ini!'
                ], 400);
            }

            if ($presensi->waktu_keluar) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan presensi keluar pada pukul ' . 
                                Carbon::parse($presensi->waktu_keluar)->format('H:i')
                ], 400);
            }

            // Validasi lokasi (opsional untuk keluar, bisa dikonfigurasi)
            $validasi_lokasi = $this->validasiLokasi($request->latitude, $request->longitude);

            DB::beginTransaction();

            $waktu_sekarang = Carbon::now();
            
            $presensi->update([
                'waktu_keluar' => $waktu_sekarang->format('H:i:s'),
                'lokasi_keluar' => $validasi_lokasi['nama_lokasi'] ?? 'Lokasi tidak terdeteksi',
                'latitude_keluar' => $request->latitude,
                'longitude_keluar' => $request->longitude,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Presensi keluar berhasil dicatat pada pukul ' . $waktu_sekarang->format('H:i'),
                'data' => [
                    'waktu_keluar' => $waktu_sekarang->format('H:i'),
                    'lokasi' => $validasi_lokasi['nama_lokasi'] ?? 'Lokasi tidak terdeteksi'
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function validasiLokasi($lat, $lng)
    {
        $lokasi_kantor = PengaturanLokasi::where('aktif', true)->get();

        foreach ($lokasi_kantor as $lokasi) {
            $jarak = $this->hitungJarak(
                $lat, 
                $lng, 
                $lokasi->latitude, 
                $lokasi->longitude
            );

            if ($jarak <= $lokasi->radius_meter) {
                return [
                    'valid' => true,
                    'nama_lokasi' => $lokasi->nama_lokasi,
                    'jarak' => $jarak
                ];
            }
        }

        $jarak_terdekat = 999999;
        foreach ($lokasi_kantor as $lokasi) {
            $jarak = $this->hitungJarak($lat, $lng, $lokasi->latitude, $lokasi->longitude);
            if ($jarak < $jarak_terdekat) {
                $jarak_terdekat = $jarak;
            }
        }

        return [
            'valid' => false,
            'jarak' => $jarak_terdekat
        ];
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earth_radius = 6371000; // dalam meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earth_radius * $c;

        return $distance;
    }

    public function riwayat()
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $bulan = request('bulan', Carbon::now()->month);
        $tahun = request('tahun', Carbon::now()->year);

        $riwayat = Presensi::where('pegawai_id', $pegawai->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('presensi.riwayat', compact('riwayat', 'bulan', 'tahun'));
    }
}