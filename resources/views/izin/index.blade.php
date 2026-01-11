@extends('layouts.app')

@section('title', 'Daftar Izin')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h3><i class="bi bi-file-earmark-text"></i> Daftar Pengajuan Izin</h3>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('izin.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-circle"></i> Ajukan Izin Baru
        </a>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body">
        @if($daftar_izin->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Periode Izin</th>
                        <th>Jenis Izin</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftar_izin as $index => $izin)
                    <tr>
                        <td>{{ $daftar_izin->firstItem() + $index }}</td>
                        <td>
                            {{ $izin->created_at->format('d/m/Y') }}
                            <br>
                            <small class="text-muted">{{ $izin->waktu_pengajuan }}</small>
                        </td>
                        <td>
                            <strong>{{ $izin->tanggal_mulai->format('d/m/Y') }}</strong>
                            @if($izin->tanggal_mulai != $izin->tanggal_selesai)
                                s/d 
                                <strong>{{ $izin->tanggal_selesai->format('d/m/Y') }}</strong>
                            @endif
                        </td>
                        <td>
                            @if($izin->jenis_izin == 'sakit')
                                <span class="badge bg-danger">
                                    <i class="bi bi-hospital"></i> Sakit
                                </span>
                            @elseif($izin->jenis_izin == 'kuliah')
                                <span class="badge bg-info">
                                    <i class="bi bi-book"></i> Kuliah
                                </span>
                            @elseif($izin->jenis_izin == 'cuti')
                                <span class="badge bg-success">
                                    <i class="bi bi-umbrella"></i> Cuti
                                </span>
                            @elseif($izin->jenis_izin == 'keperluan_keluarga')
                                <span class="badge bg-warning">
                                    <i class="bi bi-people"></i> Keperluan Keluarga
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-file"></i> Lainnya
                                </span>
                            @endif
                        </td>
                        <td>
                            <small>{{ \Str::limit($izin->keterangan, 50) }}</small>
                        </td>
                        <td>
                            @if($izin->status_persetujuan == 'pending')
                                <span class="badge bg-warning">
                                    <i class="bi bi-hourglass-split"></i> Pending
                                </span>
                            @elseif($izin->status_persetujuan == 'disetujui')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Ditolak
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('izin.show', $izin->id) }}" 
                               class="btn btn-sm btn-info" 
                               title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            
                            @if($izin->status_persetujuan == 'pending')
                            <form action="{{ route('izin.destroy', $izin->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin membatalkan izin ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Batalkan">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $daftar_izin->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">Belum ada pengajuan izin</p>
            <a href="{{ route('izin.create') }}" class="btn btn-primary-custom mt-2">
                <i class="bi bi-plus-circle"></i> Ajukan Izin Sekarang
            </a>
        </div>
        @endif
    </div>
</div>
@endsection