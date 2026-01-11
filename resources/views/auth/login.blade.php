@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Login</h4>
            <p class="text-muted mb-4">Masuk untuk mengelola arsip surat kampus.</p>

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required
                           autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input id="password" type="password" name="password"class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">👁</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat Saya</label>
                </div>

                    <a href="{{ route('password.request') }}"class="text-decoration-none small fw-semibold">Lupa kata sandi?</a>
            </div>

            <button class="btn btn-primary w-100 mb-3" type="submit">Masuk</button>

            <div class="text-center">
                <span class="text-muted">Belum punya akun?</span>
                <a href="{{ route('register') }}"class="text-decoration-none fw-semibold">Daftar</a>
            </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('togglePassword');
    const input = document.getElementById('password');
    if (!btn || !input) return;

    btn.addEventListener('click', function () {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
});
</script>
@endpush
