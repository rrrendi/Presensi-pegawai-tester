@extends('layouts.app')

@section('title', 'Detail Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="{{ route('izin.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card card-custom">
            <div class="card-body">
                <h4 class="mb-4">
                    <i class="bi bi-file-earmark-text"></i> Detail Pengajuan Izin
                </h4>

                <!-- Status Persetujuan -->
                <div class="alert 
                    @if($izin->status_persetujuan == 'pending') alert-warning
                    @elseif($izin->status_persetujuan == 'disetujui') alert-success
                    @else alert-danger
                    @endif
                    text-center mb-4">
                    <h5 class="mb-0">
                        @if($izin->status_persetujuan == 'pending')
                            <i class="bi bi-hourglass-split"></i> Status: Menunggu Persetujuan
                        @elseif($izin->status_persetujuan == 'disetujui')
                            <i class="bi bi-check-circle"></i> Status: Disetujui
                        @else
                            <i class="bi bi-x-circle"></i> Status: Ditolak
                        @endif
                    </h5>
                </div>

                <!-- Informasi Izin -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Nama Pegawai</strong></td>
                                <td>: {{ $izin->pegawai->nama }}</td>
                            </tr>
                            <tr>
                                <td><strong>NIP</strong></td>
                                <td>: {{ $izin->pegawai->nip }}</td>
                            </tr>
                            <tr>
                                <td><strong>Divisi</strong></td>
                                <td>: {{ $izin->pegawai->divisi }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Izin</strong></td>
                                <td>: 
                                    @if($izin->jenis_izin == 'sakit')
                                        <span class="badge bg-danger">Sakit</span>
                                    @elseif($izin->jenis_izin == 'kuliah')
                                        <span class="badge bg-info">Kuliah</span>
                                    @elseif($izin->jenis_izin == 'cuti')
                                        <span class="badge bg-success">Cuti</span>
                                    @elseif($izin->jenis_izin == 'keperluan_keluarga')
                                        <span class="badge bg-warning">Keperluan Keluarga</span>
                                    @else
                                        <span class="badge bg-secondary">Lainnya</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Tanggal Mulai</strong></td>
                                <td>: {{ $izin->tanggal_mulai->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Selesai</strong></td>
                                <td>: {{ $izin->tanggal_selesai->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Durasi</strong></td>
                                <td>: {{ $izin->tanggal_mulai->diffInDays($izin->tanggal_selesai) + 1 }} hari</td>
                            </tr>
                            <tr>
                                <td><strong>Waktu Pengajuan</strong></td>
                                <td>: {{ $izin->created_at->format('d/m/Y H:i') }} WIB</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Keterangan:</h6>
                    <div class="p-3 bg-light rounded">
                        {{ $izin->keterangan }}
                    </div>
                </div>

                <!-- Lokasi -->
                @if($izin->lokasi)
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Lokasi:</h6>
                    <div class="p-3 bg-light rounded">
                        <i class="bi bi-geo-alt"></i> {{ $izin->lokasi }}
                    </div>
                </div>
                @endif

                <!-- Foto Bukti -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Foto Bukti:</h6>
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $izin->foto_bukti) }}" 
                             alt="Foto Bukti" 
                             class="img-fluid rounded"
                             style="max-height: 400px; cursor: pointer;"
                             onclick="window.open(this.src, '_blank')">
                        <br>
                        <small class="text-muted">Klik foto untuk memperbesar</small>
                    </div>
                </div>

                <!-- Catatan Admin -->
                @if($izin->catatan_admin && $izin->status_persetujuan != 'pending')
                <div class="alert alert-info">
                    <h6 class="fw-bold mb-2">
                        <i class="bi bi-chat-dots"></i> Catatan Admin:
                    </h6>
                    <p class="mb-0">{{ $izin->catatan_admin }}</p>
                </div>
                @endif

                <!-- Tombol Aksi -->
                @if($izin->status_persetujuan == 'pending')
                <div class="mt-4">
                    <form action="{{ route('izin.destroy', $izin->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Yakin ingin membatalkan pengajuan izin ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Batalkan Pengajuan
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection