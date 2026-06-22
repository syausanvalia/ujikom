@extends('layouts.app')

@section('content')
<div class="row g-4 justify-content-center">
    <!-- Profile Card Header & Quick Info -->
    <div class="col-lg-10">
        <div class="card card-custom border-0 p-4 mb-4 text-white bg-grad-primary shadow-sm rounded-4 position-relative overflow-hidden">
            <!-- Background Decorative Shape -->
            <div class="position-absolute" style="right: -30px; bottom: -30px; opacity: 0.15; pointer-events: none;">
                <i class="fa-solid fa-id-card" style="font-size: 15rem;"></i>
            </div>
            
            <div class="d-flex flex-column flex-md-row align-items-center gap-4 position-relative">
                <div class="p-3 bg-white/20 rounded-circle border border-white/30 d-inline-block">
                    <i class="fa-solid fa-circle-user text-white" style="font-size: 5rem;"></i>
                </div>
                <div class="text-center text-md-start">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3 py-2 rounded-pill mb-2 fw-semibold">
                        Kode Pelanggan: {{ $pelanggan->KdPelanggan }}
                    </span>
                    <h2 class="fw-bold mb-1">{{ $pelanggan->NmPelanggan }}</h2>
                    <p class="mb-0 opacity-80"><i class="fa-regular fa-envelope me-2"></i>{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Form Column -->
    <div class="col-lg-10">
        <form action="{{ route('pelanggan.profile.update') }}" method="POST">
            @csrf
            <div class="row g-4">
                <!-- Edit Profile Form Fields -->
                <div class="col-md-7">
                    <div class="card card-custom border-0 p-4 h-100">
                        <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-user-gear me-2"></i>Detail Profil</h5>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-secondary">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-signature text-muted"></i></span>
                                <input type="text" name="name" id="name" class="form-control bg-light border-start-0 @error('name') is-invalid @enderror" value="{{ old('name', $pelanggan->NmPelanggan) }}" required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                <input type="email" name="email" id="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Telpon" class="form-label fw-medium text-secondary">Nomor Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                <input type="text" name="Telpon" id="Telpon" class="form-control bg-light border-start-0 @error('Telpon') is-invalid @enderror" value="{{ old('Telpon', $pelanggan->Telpon) }}" required>
                            </div>
                            @error('Telpon')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Kota" class="form-label fw-medium text-secondary">Kota</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-city text-muted"></i></span>
                                <input type="text" name="Kota" id="Kota" class="form-control bg-light border-start-0 @error('Kota') is-invalid @enderror" value="{{ old('Kota', $pelanggan->Kota) }}" required>
                            </div>
                            @error('Kota')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Alamat" class="form-label fw-medium text-secondary">Alamat Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-map-location-dot text-muted"></i></span>
                                <textarea name="Alamat" id="Alamat" rows="3" class="form-control bg-light border-start-0 @error('Alamat') is-invalid @enderror" required>{{ old('Alamat', $pelanggan->Alamat) }}</textarea>
                            </div>
                            @error('Alamat')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Change Password Form Fields -->
                <div class="col-md-5">
                    <div class="card card-custom border-0 p-4 h-100 d-flex flex-column">
                        <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-key me-2"></i>Ubah Kata Sandi</h5>
                        <p class="text-muted small mb-4">Kosongkan kolom berikut jika Anda tidak ingin memperbarui kata sandi Anda saat ini.</p>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium text-secondary">Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-medium text-secondary">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock-open text-muted"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control bg-light border-start-0" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>

                        <div class="d-grid mt-auto pt-4">
                            <button type="submit" class="btn btn-primary fw-semibold py-2" style="border-radius: 0.5rem; font-size: 0.95rem;">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
