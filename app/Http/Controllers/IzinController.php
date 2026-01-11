<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class IzinController extends Controller
{
    public function index()
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $daftar_izin = Izin::where('pegawai_id', $pegawai->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('izin.index', compact('daftar_izin'));
    }

    public function create()
    {
        return view('izin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_izin' => 'required|in:sakit,kuliah,cuti,keperluan_keluarga,lainnya',
            'keterangan' => 'required|string|max:500',
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'lokasi' => 'nullable|string|max:255',
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai harus diisi',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini',
            'tanggal_selesai.required' => 'Tanggal selesai harus diisi',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai',
            'jenis_izin.required' => 'Jenis izin harus dipilih',
            'keterangan.required' => 'Keterangan harus diisi',
            'keterangan.max' => 'Keterangan maksimal 500 karakter',
            'foto_bukti.required' => 'Foto bukti harus diupload',
            'foto_bukti.image' => 'File harus berupa gambar',
            'foto_bukti.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'foto_bukti.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        try {
            DB::beginTransaction();

            $pegawai = Auth::guard('pegawai')->user();

            // Upload foto
            $foto_bukti = $request->file('foto_bukti');
            $nama_file = 'izin_' . $pegawai->nip . '_' . time() . '.' . $foto_bukti->extension();
            $foto_path = $foto_bukti->storeAs('bukti_izin', $nama_file, 'public');

            Izin::create([
                'pegawai_id' => $pegawai->id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jenis_izin' => $request->jenis_izin,
                'keterangan' => $request->keterangan,
                'foto_bukti' => $foto_path,
                'lokasi' => $request->lokasi,
                'waktu_pengajuan' => Carbon::now()->format('H:i:s'),
                'status_persetujuan' => 'pending',
            ]);

            DB::commit();

            return redirect()->route('izin.index')
                ->with('success', 'Pengajuan izin berhasil dikirim dan menunggu persetujuan!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Hapus file jika ada error
            if (isset($foto_path) && Storage::disk('public')->exists($foto_path)) {
                Storage::disk('public')->delete($foto_path);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $pegawai = Auth::guard('pegawai')->user();
        
        $izin = Izin::where('id', $id)
            ->where('pegawai_id', $pegawai->id)
            ->firstOrFail();

        return view('izin.show', compact('izin'));
    }

    public function destroy($id)
    {
        try {
            $pegawai = Auth::guard('pegawai')->user();
            
            $izin = Izin::where('id', $id)
                ->where('pegawai_id', $pegawai->id)
                ->where('status_persetujuan', 'pending')
                ->firstOrFail();

            DB::beginTransaction();

            // Hapus file foto
            if (Storage::disk('public')->exists($izin->foto_bukti)) {
                Storage::disk('public')->delete($izin->foto_bukti);
            }

            $izin->delete();

            DB::commit();

            return redirect()->route('izin.index')
                ->with('success', 'Pengajuan izin berhasil dibatalkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}