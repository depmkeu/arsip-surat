@extends('layouts.app')

@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Lupa Kata Sandi</h4>
            <p class="text-muted mb-4">
                Masukkan email yang terdaftar. Link reset password akan dikirim ke email.
            </p>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ __('passwords.sent') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Kirim Link Reset Password
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">← Kembali ke Login</a>
            </div>
        </div>
    </div>
</div>
@endsection
