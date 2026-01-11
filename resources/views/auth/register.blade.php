@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Register</h4>
            <p class="text-muted mb-4">Buat akun untuk mahasiswa.</p>

            {{-- Alert error umum (opsional). Kalau mau hilangkan, hapus blok ini --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text"
                           name="nim"
                           value="{{ old('nim') }}"
                           class="form-control @error('nim') is-invalid @enderror"
                           required>
                    @error('nim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Gunakan NIM yang belum terdaftar.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input id="password"
                               type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Tampilkan password">
                            👁
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               class="form-control @error('password_confirmation') is-invalid @enderror"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi password">
                            👁
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary w-100" type="submit">Daftar</button>

                <div class="text-center mt-3">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pass = document.getElementById('password');
    const passBtn = document.getElementById('togglePassword');

    const conf = document.getElementById('password_confirmation');
    const confBtn = document.getElementById('togglePasswordConfirm');

    if (pass && passBtn) {
        passBtn.addEventListener('click', function () {
            const isHidden = pass.type === 'password';
            pass.type = isHidden ? 'text' : 'password';
            passBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    }

    if (conf && confBtn) {
        confBtn.addEventListener('click', function () {
            const isHidden = conf.type === 'password';
            conf.type = isHidden ? 'text' : 'password';
            confBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password');
        });
    }
});
</script>
@endpush
