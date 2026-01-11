@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .stat-card {
        border-radius: 15px;
        padding: 1.5rem;
        color: white;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .stat-card .icon {
        font-size: 3rem;
        opacity: 0.3;
        position: absolute;
        right: 20px;
        top: 20px;
    }
    
    .stat-card h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .stat-card p {
        margin-bottom: 0;
        font-weight: 500;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .presensi-status {
        background: white;
        border-radius: 15px;
        padding: 2rem;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-hadir {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-belum {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-terlambat {
        background: #f8d7da;
        color: #721c24;
    }
</style>
@endsection

@section('content')
<!-- Welcome Card -->
<div class="welcome-card">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="mb-2">
                <i class="bi bi-hand-wave"></i> 
                Selamat Datang, {{ Auth::guard('pegawai')->user()->nama }}!
            </h2>
            <p class="mb-0">
                <i class="bi bi-briefcase"></i> {{ Auth::guard('pegawai')->user()->jabatan }} - 
                {{ Auth::guard('pegawai')->user()->divisi }}
            </p>
        </div>
        <div class="col-md-4 text-end">
            <h3 class="mb-0">{{ now()->format('d F Y') }}</h3>
            <p class="mb-0" id="jam-sekarang">{{ now()->format('H:i:s') }} WIB</p>
        </div>
    </div>
</div>

<!-- Status Presensi Hari Ini -->
<div class="card card-custom presensi-status mb-4">
    <h5 class="mb-3"><i class="bi bi-calendar-check"></i> Status Presensi Hari Ini</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-box-arrow-in-right fs-3 text-success me-3"></i>
                <div>
                    <small class="text-muted">Waktu Masuk</small>
                    <h5 class="mb-0">
                        @if($presensi_hari_ini && $presensi_hari_ini->waktu_masuk)
                            {{ \Carbon\Carbon::parse($presensi_hari_ini->waktu_masuk)->format('H:i') }} WIB
                        @else
                            <span class="text-muted">Belum Presensi</span>
                        @endif
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-box-arrow-right fs-3 text-danger me-3"></i>
                <div>
                    <small class="text-muted">Waktu Keluar</small>
                    <h5 class="mb-0">
                        @if($presensi_hari_ini && $presensi_hari_ini->waktu_keluar)
                            {{ \Carbon\Carbon::parse($presensi_hari_ini->waktu_keluar)->format('H:i') }} WIB
                        @else
                            <span class="text-muted">Belum Presensi</span>
                        @endif
                    </h5>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-2">
        <small class="text-muted">Status: </small>
        @if($presensi_hari_ini)
            @if($presensi_hari_ini->status == 'hadir')
                <span class="status-badge badge-hadir">
                    <i class="bi bi-check-circle"></i> Hadir
                </span>
            @elseif($presensi_hari_ini->status == 'terlambat')
                <span class="status-badge badge-terlambat">
                    <i class="bi bi-exclamation-triangle"></i> Terlambat
                </span>
            @endif
        @else
            <span class="status-badge badge-belum">
                <i class="bi bi-clock"></i> Belum Presensi
            </span>
        @endif
    </div>
    
    <div class="mt-3">
        <a href="{{ route('presensi.index') }}" class="btn btn-primary-custom">
            <i class="bi bi-calendar-check"></i> Lihat Presensi
        </a>
    </div>
</div>

<!-- Statistik Bulan Ini -->
<h5 class="mb-3"><i class="bi bi-bar-chart"></i> Statistik Bulan {{ now()->format('F Y') }}</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-success position-relative">
            <i class="bi bi-check-circle icon"></i>
            <h3>{{ $total_hadir }}</h3>
            <p>Total Hadir</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-warning position-relative">
            <i class="bi bi-clock-history icon"></i>
            <h3>{{ $total_terlambat }}</h3>
            <p>Terlambat</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-info position-relative">
            <i class="bi bi-file-earmark-text icon"></i>
            <h3>{{ $total_izin }}</h3>
            <p>Total Izin</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-primary position-relative">
            <i class="bi bi-hourglass-split icon"></i>
            <h3>{{ $izin_pending }}</h3>
            <p>Izin Pending</p>
        </div>
    </div>
</div>

<!-- Riwayat Presensi 7 Hari Terakhir -->
<div class="card card-custom">
    <div class="card-body">
        <h5 class="mb-4"><i class="bi bi-calendar-week"></i> Riwayat 7 Hari Terakhir</h5>
        
        @if($riwayat_presensi->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat_presensi as $presensi)
                    <tr>
                        <td>{{ $presensi->tanggal->format('d/m/Y') }}</td>
                        <td>
                            @if($presensi->waktu_masuk)
                                <i class="bi bi-clock text-success"></i> 
                                {{ \Carbon\Carbon::parse($presensi->waktu_masuk)->format('H:i') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($presensi->waktu_keluar)
                                <i class="bi bi-clock text-danger"></i> 
                                {{ \Carbon\Carbon::parse($presensi->waktu_keluar)->format('H:i') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($presensi->status == 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($presensi->status == 'terlambat')
                                <span class="badge bg-warning">Terlambat</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($presensi->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">Belum ada riwayat presensi</p>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Update Jam Real-time
    function updateJam() {
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        document.getElementById('jam-sekarang').textContent = `${jam}:${menit}:${detik} WIB`;
    }
    
    // Update setiap detik
    setInterval(updateJam, 1000);
</script>
@endsection