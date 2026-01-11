@extends('layouts.app')

@section('title', 'Presensi')

@section('styles')
<style>
    .presensi-button {
        width: 100%;
        padding: 2rem;
        border-radius: 20px;
        border: none;
        font-size: 1.2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .presensi-button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .presensi-button:not(:disabled):hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .btn-masuk {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    
    .btn-keluar {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        color: white;
    }
    
    .presensi-info {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .location-status {
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
    }
    
    .location-valid {
        background: #d4edda;
        color: #155724;
        border: 2px solid #c3e6cb;
    }
    
    .location-invalid {
        background: #f8d7da;
        color: #721c24;
        border: 2px solid #f5c6cb;
    }
    
    .location-checking {
        background: #fff3cd;
        color: #856404;
        border: 2px solid #ffeeba;
    }
    
    .time-display {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection

@section('content')
<div class="row">
    <!-- Kolom Kiri: Tombol Presensi -->
    <div class="col-lg-5 mb-4">
        <div class="card card-custom">
            <div class="card-body">
                <h4 class="mb-4 text-center">
                    <i class="bi bi-calendar-check"></i> Presensi Hari Ini
                </h4>
                
                <!-- Jam Digital -->
                <div class="text-center mb-4">
                    <div class="time-display" id="jam-digital">00:00:00</div>
                    <p class="text-muted">{{ now()->format('d F Y') }}</p>
                </div>

                <!-- Info Status Lokasi -->
                <div id="location-status" class="location-status location-checking">
                    <i class="bi bi-hourglass-split"></i> Memuat status lokasi...
                </div>

                <!-- Info Presensi -->
                @if($presensi_hari_ini)
                <div class="presensi-info">
                    <div class="row">
                        <div class="col-6 text-center border-end">
                            <small class="text-muted">Waktu Masuk</small>
                            <h5 class="text-success mt-1">
                                @if($presensi_hari_ini->waktu_masuk)
                                    <i class="bi bi-check-circle"></i>
                                    {{ \Carbon\Carbon::parse($presensi_hari_ini->waktu_masuk)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </h5>
                        </div>
                        <div class="col-6 text-center">
                            <small class="text-muted">Waktu Keluar</small>
                            <h5 class="text-danger mt-1">
                                @if($presensi_hari_ini->waktu_keluar)
                                    <i class="bi bi-check-circle"></i>
                                    {{ \Carbon\Carbon::parse($presensi_hari_ini->waktu_keluar)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </h5>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Tombol Presensi Masuk -->
                <button type="button" 
                        class="presensi-button btn-masuk mb-3" 
                        id="btn-presensi-masuk"
                        @if($presensi_hari_ini && $presensi_hari_ini->waktu_masuk) disabled @endif>
                    <i class="bi bi-box-arrow-in-right"></i> 
                    Presensi Masuk
                </button>

                <!-- Tombol Presensi Keluar -->
                <button type="button" 
                        class="presensi-button btn-keluar" 
                        id="btn-presensi-keluar"
                        @if(!$presensi_hari_ini || !$presensi_hari_ini->waktu_masuk || $presensi_hari_ini->waktu_keluar) disabled @endif>
                    <i class="bi bi-box-arrow-right"></i> 
                    Presensi Keluar
                </button>

                <div class="mt-3 text-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> 
                        Pastikan GPS aktif dan Anda berada di lokasi kantor
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat Presensi -->
    <div class="col-lg-7">
        <div class="card card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Riwayat Presensi
                    </h5>
                    <a href="{{ route('presensi.riwayat') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-calendar-range"></i> Lihat Semua
                    </a>
                </div>

                @if($riwayat_presensi->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat_presensi as $presensi)
                            <tr>
                                <td>
                                    <strong>{{ $presensi->tanggal->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $presensi->tanggal->format('l') }}</small>
                                </td>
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
                                    <small>{{ $presensi->lokasi_masuk ?? '-' }}</small>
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

                <div class="mt-3">
                    {{ $riwayat_presensi->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">Belum ada riwayat presensi</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentLatitude = null;
    let currentLongitude = null;
    let locationValid = false;

    // Update Jam Digital
    function updateJam() {
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        $('#jam-digital').text(`${jam}:${menit}:${detik}`);
    }
    
    setInterval(updateJam, 1000);
    updateJam();

    // Fungsi untuk mendapatkan lokasi
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    currentLatitude = position.coords.latitude;
                    currentLongitude = position.coords.longitude;
                    
                    // Update status lokasi
                    $('#location-status').removeClass('location-checking location-invalid')
                        .addClass('location-valid')
                        .html('<i class="bi bi-check-circle"></i> Lokasi terdeteksi dan valid untuk presensi');
                    
                    locationValid = true;
                },
                function(error) {
                    $('#location-status').removeClass('location-checking location-valid')
                        .addClass('location-invalid')
                        .html('<i class="bi bi-x-circle"></i> Gagal mendapatkan lokasi. Pastikan GPS aktif!');
                    
                    locationValid = false;
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Lokasi Ditolak',
                        text: 'Mohon aktifkan GPS dan izinkan akses lokasi untuk melakukan presensi',
                        confirmButtonText: 'Mengerti'
                    });
                }
            );
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Browser Tidak Mendukung',
                text: 'Browser Anda tidak mendukung Geolocation',
                confirmButtonText: 'Mengerti'
            });
        }
    }

    // Panggil fungsi lokasi saat halaman dimuat
    $(document).ready(function() {
        getLocation();
    });

    // Presensi Masuk
    $('#btn-presensi-masuk').click(function() {
        if (!locationValid || !currentLatitude || !currentLongitude) {
            Swal.fire({
                icon: 'warning',
                title: 'Lokasi Tidak Terdeteksi',
                text: 'Mohon aktifkan GPS dan refresh halaman',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Presensi Masuk',
            text: 'Apakah Anda yakin ingin melakukan presensi masuk?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Presensi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                prosesPresensi('masuk');
            }
        });
    });

    // Presensi Keluar
    $('#btn-presensi-keluar').click(function() {
        if (!locationValid || !currentLatitude || !currentLongitude) {
            Swal.fire({
                icon: 'warning',
                title: 'Lokasi Tidak Terdeteksi',
                text: 'Mohon aktifkan GPS dan refresh halaman',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Presensi Keluar',
            text: 'Apakah Anda yakin ingin melakukan presensi keluar?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Presensi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                prosesPresensi('keluar');
            }
        });
    });

    // Fungsi proses presensi
    function prosesPresensi(jenis) {
        const url = jenis === 'masuk' 
            ? '{{ route("presensi.masuk") }}' 
            : '{{ route("presensi.keluar") }}';
        
        const btnId = jenis === 'masuk' ? '#btn-presensi-masuk' : '#btn-presensi-keluar';
        
        // Disable button
        $(btnId).prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Memproses...');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                latitude: currentLatitude,
                longitude: currentLongitude
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message,
                        confirmButtonText: 'Mengerti'
                    });
                    
                    // Re-enable button
                    $(btnId).prop('disabled', false);
                    if (jenis === 'masuk') {
                        $(btnId).html('<i class="bi bi-box-arrow-in-right"></i> Presensi Masuk');
                    } else {
                        $(btnId).html('<i class="bi bi-box-arrow-right"></i> Presensi Keluar');
                    }
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat memproses presensi';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: message,
                    confirmButtonText: 'Mengerti'
                });
                
                // Re-enable button
                $(btnId).prop('disabled', false);
                if (jenis === 'masuk') {
                    $(btnId).html('<i class="bi bi-box-arrow-in-right"></i> Presensi Masuk');
                } else {
                    $(btnId).html('<i class="bi bi-box-arrow-right"></i> Presensi Keluar');
                }
            }
        });
    }
</script>
@endsection