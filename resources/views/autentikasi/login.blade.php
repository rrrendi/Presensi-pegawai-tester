@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }
    
    .login-card {
        max-width: 450px;
        width: 100%;
    }
    
    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 20px 20px 0 0;
        text-align: center;
    }
    
    .login-body {
        padding: 2.5rem;
        background: white;
        border-radius: 0 0 20px 20px;
    }
    
    .form-control-custom {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control-custom:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .input-group-text-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        border-radius: 10px 0 0 10px;
        padding: 12px 15px;
    }
    
    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }
    
    .company-logo {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2.5rem;
        color: #667eea;
    }
</style>
@endsection

@section('content')
<div class="login-card">
    <div class="card-custom">
        <div class="login-header">
            <div class="company-logo">
                <i class="bi bi-building"></i>
            </div>
            <h3 class="mb-2">Sistem Presensi</h3>
            <p class="mb-0">PT Rastek Inovasi Digital</p>
        </div>
        
        <div class="login-body">
            <h5 class="text-center mb-4">Silakan Login</h5>
            
            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">NIP</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-custom">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" 
                               name="nip" 
                               class="form-control form-control-custom @error('nip') is-invalid @enderror" 
                               placeholder="Masukkan NIP Anda"
                               value="{{ old('nip') }}"
                               autofocus>
                    </div>
                    @error('nip')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-custom">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" 
                               name="password" 
                               class="form-control form-control-custom @error('password') is-invalid @enderror" 
                               placeholder="Masukkan Password"
                               id="password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ingat_saya" id="ingatSaya">
                        <label class="form-check-label" for="ingatSaya">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Gunakan NIP dan Password yang telah diberikan
                </small>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-3">
        <small class="text-white">
            &copy; {{ date('Y') }} PT Rastek Inovasi Digital
        </small>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Toggle Password Visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    });
</script>
@endsection