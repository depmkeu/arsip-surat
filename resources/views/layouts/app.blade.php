<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Persuratan FT')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --brand-blue: #0d6efd;
            --brand-blue-600: #0b5ed7;
            --brand-dark: #111827;
            --brand-bg: #f6f7fb;
            --sidebar-w: 260px;
        }

        body{
            background: var(--brand-bg);
            font-family: "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
            color: #111;
        }

        label.required::after{
            content: " *";
            color: #dc3545; /* merah bootstrap */
            font-weight: 700;
        }

        /* Layout */
        .app-shell{ min-height: 100vh; display: flex; }
        .sidebar{
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--brand-blue), var(--brand-blue-600));
            color: #fff;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 18px 14px;
        }
        .brand{
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 10px;
            border-radius: 14px;
            background: rgba(255,255,255,.08);
            text-decoration: none;
            color: #fff;
        }
        .brand .logo{
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255,255,255,.18);
            display: grid;
            place-items: center;
            font-weight: 900;
        }
        .brand .title{ font-weight: 800; line-height: 1.1; }
        .brand .subtitle{ font-size: 12px; opacity: .85; }

        .nav-group{ margin-top: 18px; }
        .nav-label{ font-size: 11px; opacity: .85; letter-spacing: .3px; padding: 0 10px; margin-bottom: 8px; }

        .side-link{
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            color: rgba(255,255,255,.92);
            text-decoration: none;
            font-weight: 600;
        }
        .side-link:hover{ background: rgba(255,255,255,.10); color: #fff; }
        .side-link.active{ background: rgba(255,255,255,.18); color: #fff; }
        .side-ico{ width: 20px; text-align: center; opacity: .95; }

        .sidebar-footer{
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: 14px;
        }
        .user-pill{
            background: rgba(255,255,255,.10);
            border-radius: 14px;
            padding: 10px 12px;
        }
        .role-badge{ font-size: 11px; font-weight: 800; border-radius: 999px; padding: 4px 8px; background: rgba(255,255,255,.18); }

        .main{
            flex: 1;
            padding: 18px 18px 28px;
        }
        .topbar{
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }
        .topbar h1{ font-size: 22px; margin: 0; font-weight: 900; }

        /* Card & Buttons */
        .card{
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
        }
        .btn{ border-radius: 12px; font-weight: 700; }
        .btn-primary{ background: var(--brand-blue); border: none; }
        .btn-danger, .btn-success{ border: none; }
        .btn-outline-light{ border-width: 2px; font-weight: 700; }

        /* Tables */
        .table{ background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,.06); }
        .table thead{ background: var(--brand-blue); color: #fff; }
        .table th{ font-weight: 800; letter-spacing: .2px; }
        .table td{ vertical-align: middle; }

        /* Badge status */
        .badge-status{ padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; display: inline-block; }
        .badge-baru{ background: #e7f1ff; color: #0b5ed7; }
        .badge-dibaca{ background: #e9ecef; color: #212529; }
        .badge-diproses{ background: #fff3cd; color: #664d03; }
        .badge-selesai{ background: #d1e7dd; color: #0f5132; }
        .badge-ditolak{ background: #f8d7da; color: #842029; }

        /* Surat keluar */
        .badge-draf{ background:#e9ecef; color:#212529; }
        .badge-final{ background:#e7f1ff; color:#0b5ed7; }
        .badge-terkirim{ background:#d1e7dd; color:#0f5132; }
        .badge-dibatalkan{ background:#f8d7da; color:#842029; }

        /* Agenda */
        .badge-direncanakan{ background:#e7f1ff; color:#0b5ed7; }
        .badge-berjalan{ background:#fff3cd; color:#664d03; }

        .page-header{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px; }
        .page-title{ margin:0; font-weight:900; }
        .auth-wrap{ min-height: calc(100vh - 60px); display:flex; align-items:center; justify-content:center; }
        .auth-card{ width: 100%; max-width: 520px; }

        @media (max-width: 992px){
            .sidebar{ position: fixed; left: -9999px; }
            .main{ padding: 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

@php
    $u = auth()->user();
    $role = $u?->role;
@endphp

<div class="app-shell">
    <aside class="sidebar d-none d-lg-block">
        <a class="brand" href="{{ route('dashboard') }}">
            <div class="logo">FT</div>
            <div>
                <div class="title">Sistem Persuratan</div>
                <div class="subtitle">Fakultas Teknik</div>
            </div>
        </a>

        @auth
            <div class="nav-group">
                <div class="nav-label">MENU</div>

                <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="side-ico">🏠</span> Dashboard
                </a>

                <a class="side-link {{ request()->routeIs('surat-masuks.*') ? 'active' : '' }}" href="{{ route('surat-masuks.index') }}">
                    <span class="side-ico">📩</span>
                    {{ auth()->user()?->isMahasiswa() ? 'Pengajuan Surat' : 'Surat Masuk' }}
                </a>

                @if(in_array($role, ['admin','staff','pimpinan']))
                    <a class="side-link {{ request()->routeIs('surat-keluars.*') ? 'active' : '' }}" href="{{ route('surat-keluars.index') }}">
                        <span class="side-ico">📤</span> Surat Keluar
                    </a>
                    <a class="side-link {{ request()->routeIs('agenda-kegiatans.*') ? 'active' : '' }}" href="{{ route('agenda-kegiatans.index') }}">
                        <span class="side-ico">🗓️</span> Agenda
                    </a>
                    <a class="side-link {{ request()->routeIs('disposisis.*') ? 'active' : '' }}" href="{{ route('disposisis.index') }}">
                        <span class="side-ico">🧾</span> Disposisi
                    </a>
                @endif

                @if(in_array($role, ['admin','staff']))
                    <a class="side-link {{ request()->routeIs('kategori-surats.*') ? 'active' : '' }}" href="{{ route('kategori-surats.index') }}">
                        <span class="side-ico">🏷️</span> Kategori
                    </a>
                    <a class="side-link {{ request()->routeIs('jenis-agendas.*') ? 'active' : '' }}" href="{{ route('jenis-agendas.index') }}">
                        <span class="side-ico">🧩</span> Jenis Agenda
                    </a>
                @endif
            </div>

            <div class="sidebar-footer">
                <div class="user-pill mb-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold">{{ $u->name }}</div>
                            <div class="opacity-75" style="font-size:12px">{{ $u->email }}</div>
                        </div>
                        <span class="role-badge text-uppercase">{{ $role }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light w-100" type="submit">Logout</button>
                </form>
            </div>
        @endauth

        @guest
            <div class="nav-group">
                <div class="nav-label">AKUN</div>
                <a class="side-link" href="{{ route('login') }}"><span class="side-ico">🔐</span> Login</a>
                <a class="side-link" href="{{ route('register') }}"><span class="side-ico">📝</span> Register</a>
            </div>
        @endguest
    </aside>

    <main class="main">
        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm">✅ {{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <div class="fw-bold mb-2">Terjadi error:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
