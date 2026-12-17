@extends('layouts.app')
@section('title', 'Masuk - DompetKu')
@section('body-class', 'min-vh-100')

@section('content')
    <div class="dk-auth-split">
        <aside class="dk-auth-aside" aria-label="Pengantar DompetKu">
            <div class="d-flex align-items-center gap-2">
                <span class="dk-logo-frame">
                    <img src="{{ asset('logo.png') }}" alt="DompetKu" width="28" height="28">
                </span>
                <span class="dk-display fs-4 fw-semibold text-white">DompetKu</span>
            </div>

            <div style="max-width: 420px;">
                <p class="dk-section-label mb-2">Buku Kas Pribadi</p>
                <h2 class="dk-display display-5 fw-semibold mb-3">Kendali penuh atas arus kas harian Anda.</h2>
                <p class="dk-aside-muted mb-0">
                    Catat pemasukan dan pengeluaran, kelola pos kategori, pantau target tabungan, dan unduh rekap bulanan dari satu ruang kerja yang tenang.
                </p>
            </div>

            <div class="small dk-aside-muted">
                &copy; {{ date('Y') }} DompetKu
            </div>
        </aside>

        <div class="dk-auth-form-pane">
            <div class="w-100" style="max-width: 420px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="/" class="text-decoration-none d-inline-flex align-items-center gap-2 small fw-semibold" style="color: var(--dk-ink);">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Beranda</span>
                    </a>
                    <button type="button" class="btn btn-outline-secondary dk-icon-btn" data-theme-toggle
                        aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ganti tema">
                        <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                    </button>
                </div>

                <div class="mb-4">
                    <h1 class="dk-display h2 fw-semibold mb-1">Masuk ke DompetKu</h1>
                    <p class="text-muted small mb-0">Lanjutkan pencatatan keuangan harian Anda</p>
                </div>

                <div class="dk-card p-4">
                    <x-flash-alerts />

                    <form action="{{ route('login') }}" method="POST" data-loading-form>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" class="form-control" placeholder="contoh@email.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                                <input type="password" id="password" name="password" required
                                    autocomplete="current-password" class="form-control" placeholder="Masukkan password">
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label text-muted small">Ingat saya di perangkat ini</label>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-semibold" data-loading-text="Memeriksa akun...">
                            Masuk ke Buku Kas
                        </button>
                    </form>
                </div>

                <p class="text-center text-muted small mt-4 mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--dk-brand-text);">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
