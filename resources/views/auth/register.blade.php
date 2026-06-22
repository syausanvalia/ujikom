@extends('layouts.app')

@section('content')
<style>
    /* Fullpage Purple Background Wrapper */
    .auth-wrapper {
        position: relative;
        height: 100vh;
        width: 100vw;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #7c3aed, #a855f7, #6d28d9);
    }

    /* Floating Back Button (Static at top-left corner of screen) */
    .btn-back {
        position: absolute;
        top: 2rem;
        left: 2rem;
        z-index: 100;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #334155;
        background-color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        padding: 0.6rem 1.1rem;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid #e2e8f0;
    }
    .btn-back:hover {
        color: #7c3aed;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.15);
    }
    .btn-back i {
        font-size: 0.9rem;
    }

    /* Background Info Panel (100% width, static behind the sliding form) */
    .auth-back-panel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        z-index: 1;
        color: #ffffff;
    }

    /* Each half of the background text */
    .info-half {
        width: 50%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 4rem;
        text-align: center;
        box-sizing: border-box;
    }

    /* Static Text alignment transitions */
    .info-left-half {
        opacity: 0;
        transition: opacity 0.6s ease;
    }
    .auth-wrapper.register-active .info-left-half {
        opacity: 1;
    }

    .info-right-half {
        opacity: 1;
        transition: opacity 0.6s ease;
    }
    .auth-wrapper.register-active .info-right-half {
        opacity: 0;
    }

    .info-half h2 {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }
    .info-half p {
        font-size: 1.05rem;
        line-height: 1.7;
        opacity: 0.9;
        max-width: 400px;
        margin-bottom: 0;
    }

    /* Sliding Form Panel (50% width, slides left <-> right) */
    .auth-form-panel {
        position: absolute;
        top: 0;
        left: 0;
        width: 50%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #ffffff;
        padding: 3rem;
        z-index: 5;
        will-change: transform;
        transition: transform 0.8s cubic-bezier(0.85, 0, 0.15, 1);
        transform: translate3d(0, 0, 0);
    }

    /* Active Register State: slides ONLY the form panel to the right */
    .auth-wrapper.register-active .auth-form-panel {
        transform: translate3d(100%, 0, 0);
    }

    .auth-form-content {
        width: 100%;
        max-width: 500px; /* Slightly wider to accommodate 2-column inputs nicely */
        position: relative;
    }

    /* Static Brand Logo */
    .auth-brand {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: #0f172a;
        margin-bottom: 2rem;
    }
    .auth-brand i {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Form transition wrapper styles */
    .form-wrapper {
        width: 100%;
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .login-form-wrapper {
        opacity: 1;
        pointer-events: all;
        transform: translateY(0);
    }
    .register-form-wrapper {
        opacity: 0;
        pointer-events: none;
        transform: translateY(20px);
        position: absolute;
        top: 0;
        left: 0;
    }

    /* Active Register state transitions for forms */
    .auth-wrapper.register-active .login-form-wrapper {
        opacity: 0;
        pointer-events: none;
        transform: translateY(-20px);
        position: absolute;
        top: 0;
        left: 0;
    }
    .auth-wrapper.register-active .register-form-wrapper {
        opacity: 1;
        pointer-events: all;
        transform: translateY(0);
        position: relative;
    }

    /* Inputs and elements styling */
    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.4rem;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1.1rem;
        font-size: 0.95rem;
        background-color: #f8fafc;
        transition: all 0.3s ease;
        color: #1e293b;
        width: 100%;
    }
    .form-control:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.15);
        background-color: #fff;
        outline: none;
    }
    .form-control::placeholder {
        color: #cbd5e1;
    }

    .input-group {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .input-group:focus-within {
        border-color: #7c3aed;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.15);
        background-color: #fff;
    }
    .input-group-text {
        background-color: transparent;
        border: none;
        color: #94a3b8;
        padding-left: 1.1rem;
        padding-right: 0.5rem;
    }
    .input-group .form-control {
        border: none;
        padding: 0.8rem 1.1rem 0.8rem 0.5rem;
        font-size: 0.95rem;
        background-color: transparent;
        color: #1e293b;
    }
    .input-group .form-control:focus {
        box-shadow: none;
        outline: none;
    }

    .input-group:has(.is-invalid), .form-control.is-invalid {
        border-color: #f43f5e;
    }
    .input-group:has(.is-invalid):focus-within {
        box-shadow: 0 0 0 4px rgba(244, 63, 94, 0.15);
    }
    .invalid-feedback {
        font-size: 0.8rem;
        color: #f43f5e;
        margin-top: 0.35rem;
        padding-left: 0.25rem;
    }

    /* Submit Button styling */
    .btn-submit {
        border-radius: 12px !important;
        padding: 0.85rem !important;
        font-weight: 600 !important;
        font-size: 1rem !important;
        background: linear-gradient(135deg, #7c3aed, #6d28d9) !important;
        border: none !important;
        color: #fff !important;
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.25) !important;
        transition: all 0.3s ease !important;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(124, 58, 237, 0.35) !important;
    }
    .btn-submit:active {
        transform: translateY(0);
    }

    /* Text link styling */
    .auth-switch-wrapper {
        text-align: center;
        margin-top: 1.5rem;
    }
    .auth-switch-link {
        color: #7c3aed;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-block;
    }
    .auth-switch-link:hover {
        color: #6d28d9;
        transform: translateY(-1px);
    }

    /* Responsive Mobile layouts */
    @media (max-width: 991.98px) {
        .auth-wrapper {
            background-color: #ffffff;
            flex-direction: column;
            overflow-y: auto;
        }
        .btn-back {
            top: 1rem;
            left: 1rem;
        }
        .auth-back-panel {
            display: none; /* Hide background texts on mobile */
        }
        .auth-form-panel {
            position: relative;
            width: 100%;
            min-height: 100vh;
            left: 0 !important;
            transform: none !important;
            padding: 5rem 1.5rem 2.5rem 1.5rem; /* Add top padding to not overlap with back button on mobile */
        }
        .auth-wrapper.register-active .auth-form-panel {
            transform: none !important;
        }
    }
</style>

<div class="auth-wrapper register-active" id="authWrapper">
    <!-- Floating Back Button -->
    <a href="{{ route('home') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>

    <!-- Static Purple Back Panel -->
    <div class="auth-back-panel">
        <div class="info-half info-left-half">
            <h2>Selamat Datang!</h2>
            <p>Silakan masuk jika Anda sudah memiliki akun untuk mengakses fitur lengkap kami.</p>
        </div>
        <div class="info-half info-right-half">
            <h2>Halo, Teman Sehat!</h2>
            <p>Daftarkan diri Anda hari ini dan mulailah membeli obat dengan layanan terbaik & gratis ongkir.</p>
        </div>
    </div>

    <!-- Sliding Column: Form Content -->
    <div class="auth-form-panel">
        <div class="auth-form-content">
            <!-- Static Branding -->
            <div class="auth-brand">
                <i class="fa-solid fa-heart-pulse text-primary fs-3"></i>
                <span>Apotek Lyaa</span>
            </div>

            <!-- Login Form Wrapper (Faded out when register-active) -->
            <div class="form-wrapper login-form-wrapper">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="login-email" class="form-label">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                            <input id="login-email" type="email" class="form-control" name="email" placeholder="name@example.com">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="login-password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input id="login-password" type="password" class="form-control" name="password" placeholder="Masukkan password">
                        </div>
                    </div>

                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted small" for="remember">Ingat Saya</label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="button" class="btn btn-primary btn-submit">
                            Masuk
                        </button>
                    </div>

                    <div class="auth-switch-wrapper">
                        <a href="{{ route('register') }}" class="auth-switch-link">belum punya akun? (klik disini)</a>
                    </div>
                </form>
            </div>

            <!-- Register Form Wrapper (Visible when register-active) -->
            <div class="form-wrapper register-form-wrapper">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="reg-name" class="form-label">Nama Lengkap</label>
                            <input id="reg-name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap">
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reg-email" class="form-label">Email</label>
                            <input id="reg-email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="email@example.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="reg-password" class="form-label">Password</label>
                            <input id="reg-password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="Min 6 karakter">
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reg-password-confirm" class="form-label">Konfirmasi Password</label>
                            <input id="reg-password-confirm" type="password" class="form-control" name="password_confirmation" required placeholder="Ulangi password">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="reg-kota" class="form-label">Kota</label>
                            <input id="reg-kota" type="text" class="form-control @error('kota') is-invalid @enderror" name="kota" value="{{ old('kota') }}" required placeholder="Bandung">
                            @error('kota')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reg-telpon" class="form-label">No. HP</label>
                            <input id="reg-telpon" type="text" class="form-control @error('telpon') is-invalid @enderror" name="telpon" value="{{ old('telpon') }}" required placeholder="08xxxx">
                            @error('telpon')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="reg-alamat" class="form-label">Alamat Lengkap</label>
                        <input id="reg-alamat" type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat" value="{{ old('alamat') }}" required placeholder="Nama jalan, RT/RW, Kecamatan">
                        @error('alamat')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-submit">
                            Daftar Sekarang
                        </button>
                    </div>

                    <div class="auth-switch-wrapper">
                        <a href="{{ route('login') }}" class="auth-switch-link" id="linkToLogin">punya akun? (klik disini)</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const linkToLogin = document.getElementById('linkToLogin');
        const wrapper = document.getElementById('authWrapper');

        if (linkToLogin && wrapper) {
            linkToLogin.addEventListener('click', function (e) {
                e.preventDefault();
                
                // Slide only the white form panel back to the left side
                wrapper.classList.remove('register-active');
                
                // Redirect after the animation completes
                setTimeout(function () {
                    window.location.href = "{{ route('login') }}";
                }, 580);
            });
        }
    });
</script>
@endsection
