@extends('layouts.app')
@section('title', 'Daftar Akun - DompetKu')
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
                <p class="dk-section-label mb-2">Mulai Buku Kas Anda</p>
                <h2 class="dk-display display-5 fw-semibold mb-3">Satu ruang untuk catatan kas yang tertata.</h2>
                <p class="dk-aside-muted mb-0">
                    Kategori awal langsung disiapkan begitu akun terbuat, lengkap dengan fitur Scan Struk dan target tabungan bertahap.
                </p>
            </div>

            <div class="small dk-aside-muted">
                &copy; {{ date('Y') }} DompetKu
            </div>
        </aside>

        <div class="dk-auth-form-pane">
            <div class="w-100" style="max-width: 440px;">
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
                    <h1 class="dk-display h2 fw-semibold mb-1">Buat Akun DompetKu</h1>
                    <p class="text-muted small mb-0">Mulai catat pemasukan, pengeluaran, dan target tabungan</p>
                </div>

                <div class="dk-card p-4">
                    <x-flash-alerts />

                    <form action="{{ route('register') }}" method="POST" data-loading-form>
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                                    autocomplete="name" class="form-control" placeholder="Masukkan nama lengkap">
                            </div>
                        </div>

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
                                    autocomplete="new-password" class="form-control" placeholder="Minimal 6 karakter">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    autocomplete="new-password" class="form-control" placeholder="Ulangi password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-semibold" data-loading-text="Membuat akun...">
                            Daftar Sekarang
                        </button>
                    </form>
                </div>

                <p class="text-center text-muted small mt-4 mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--dk-brand-text);">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
