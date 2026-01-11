@extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('styles')
<style>
    .preview-foto {
        max-width: 100%;
        max-height: 300px;
        border-radius: 10px;
        display: none;
        margin-top: 1rem;
    }
    
    .file-upload-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    
    .file-upload-label {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        cursor: pointer;
        display: block;
        text-align: center;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .file-upload-label:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }
    
    .file-upload-input {
        position: absolute;
        left: -9999px;
    }
    
    .info-box {
        background: #e7f3ff;
        border-left: 4px solid #2196F3;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-body">
                <h4 class="mb-4">
                    <i class="bi bi-file-earmark-text"></i> Form Pengajuan Izin
                </h4>

                <div class="info-box">
                    <i class="bi bi-info-circle"></i>
                    <strong>Informasi:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pastikan mengisi semua data dengan benar</li>
                        <li>Upload foto bukti yang jelas (maksimal 2MB)</li>
                        <li>Pengajuan izin akan diproses oleh admin</li>
                    </ul>
                </div>

                <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" id="form-izin">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_mulai" 
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                   value="{{ old('tanggal_mulai', now()->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal_selesai" 
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                   value="{{ old('tanggal_selesai', now()->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Jenis Izin <span class="text-danger">*</span>
                        </label>
                        <select name="jenis_izin" 
                                class="form-select @error('jenis_izin') is-invalid @enderror" 
                                required>
                            <option value="">-- Pilih Jenis Izin --</option>
                            <option value="sakit" {{ old('jenis_izin') == 'sakit' ? 'selected' : '' }}>
                                Sakit
                            </option>
                            <option value="kuliah" {{ old('jenis_izin') == 'kuliah' ? 'selected' : '' }}>
                                Kuliah
                            </option>
                            <option value="cuti" {{ old('jenis_izin') == 'cuti' ? 'selected' : '' }}>
                                Cuti
                            </option>
                            <option value="keperluan_keluarga" {{ old('jenis_izin') == 'keperluan_keluarga' ? 'selected' : '' }}>
                                Keperluan Keluarga
                            </option>
                            <option value="lainnya" {{ old('jenis_izin') == 'lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>
                        @error('jenis_izin')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan <span class="text-danger">*</span>
                        </label>
                        <textarea name="keterangan" 
                                  rows="4" 
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Jelaskan alasan izin Anda secara detail..."
                                  maxlength="500"
                                  required>{{ old('keterangan') }}</textarea>
                        <small class="text-muted">Maksimal 500 karakter</small>
                        @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Lokasi (Opsional)
                        </label>
                        <input type="text" 
                               name="lokasi" 
                               class="form-control @error('lokasi') is-invalid @enderror"
                               placeholder="Contoh: Rumah Sakit XYZ, Kampus ABC, dll"
                               value="{{ old('lokasi') }}">
                        @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Foto Bukti <span class="text-danger">*</span>
                        </label>
                        <small class="d-block text-muted mb-2">
                            Upload foto surat dokter, foto di kelas, atau bukti lainnya (JPG, PNG - Max 2MB)
                        </small>
                        
                        <div class="file-upload-wrapper">
                            <label for="foto-bukti" class="file-upload-label">
                                <i class="bi bi-cloud-upload"></i> Pilih Foto Bukti
                            </label>
                            <input type="file" 
                                   name="foto_bukti" 
                                   id="foto-bukti"
                                   class="file-upload-input"
                                   accept="image/jpeg,image/png,image/jpg"
                                   required>
                        </div>
                        
                        @error('foto_bukti')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                        
                        <img id="preview-foto" class="preview-foto" alt="Preview Foto">
                        <div id="file-name" class="mt-2 text-muted"></div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary-custom flex-fill">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>
                        <a href="{{ route('izin.index') }}" class="btn btn-secondary flex-fill">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Preview Foto
    document.getElementById('foto-bukti').addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            // Validasi ukuran file (2MB)
            if (file.size > 2048000) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal 2MB',
                    confirmButtonText: 'Mengerti'
                });
                e.target.value = '';
                return;
            }
            
            // Validasi tipe file
            if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format File Salah',
                    text: 'Hanya file JPG, JPEG, dan PNG yang diperbolehkan',
                    confirmButtonText: 'Mengerti'
                });
                e.target.value = '';
                return;
            }
            
            // Preview foto
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-foto').src = e.target.result;
                document.getElementById('preview-foto').style.display = 'block';
            }
            reader.readAsDataURL(file);
            
            // Tampilkan nama file
            document.getElementById('file-name').innerHTML = 
                '<i class="bi bi-file-image"></i> <strong>' + file.name + '</strong> (' + 
                (file.size / 1024).toFixed(2) + ' KB)';
        }
    });

    // Validasi form sebelum submit
    document.getElementById('form-izin').addEventListener('submit', function(e) {
        const tanggalMulai = new Date(document.querySelector('[name="tanggal_mulai"]').value);
        const tanggalSelesai = new Date(document.querySelector('[name="tanggal_selesai"]').value);
        
        if (tanggalSelesai < tanggalMulai) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Tanggal Tidak Valid',
                text: 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai',
                confirmButtonText: 'Mengerti'
            });
            return false;
        }
    });
</script>
@endsection