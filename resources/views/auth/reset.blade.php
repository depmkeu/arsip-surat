@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Reset Password</h4>
            <p class="text-muted mb-4">
                Buat password baru untuk akun kamu.
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', request('email')) }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required
                           autofocus>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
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
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               class="form-control"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi password">
                            👁
                        </button>
                    </div>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    Simpan Password Baru
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="small">Kembali ke Login</a>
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
