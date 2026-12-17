@extends('layouts.app')

@section('title', 'Admin Dashboard - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar-admin')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1180px;">
        <x-page-header
            eyebrow="Konsol Admin"
            title="Ringkasan Sistem"
            subtitle="Pantau pertumbuhan pengguna, transaksi, serta pemakaian fitur AI.">
            <x-slot:actions>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.ai-usage.index') }}" class="btn btn-outline-success">
                    <i class="bi bi-cpu" aria-hidden="true"></i>
                    <span>AI Usage</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        <div class="row g-3 g-lg-4 mb-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="dk-card p-4 h-100">
                    <span class="text-muted small fw-semibold d-block mb-2">Total Users</span>
                    <div class="dk-display dk-num fs-3 fw-semibold">{{ number_format($totalUsers) }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="dk-card p-4 h-100">
                    <span class="text-muted small fw-semibold d-block mb-2">Total Transaksi</span>
                    <div class="dk-display dk-num fs-3 fw-semibold">{{ number_format($totalTransactions) }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="dk-card-focus p-4 h-100">
                    <span class="dk-muted-on-brand small fw-semibold d-block mb-2">Total Pemasukan</span>
                    <div class="dk-display dk-num fs-4 fw-semibold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="dk-card p-4 h-100">
                    <span class="text-muted small fw-semibold d-block mb-2">AI Calls (Hari Ini)</span>
                    <div class="dk-display dk-num fs-3 fw-semibold">{{ number_format($aiCallsToday) }}</div>
                    <small class="text-muted dk-num">Total: {{ number_format($totalAiCalls) }}</small>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <section class="dk-card p-4 h-100" aria-labelledby="heading-latest-users">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 id="heading-latest-users" class="h5 fw-bold mb-0">User Terbaru</h2>
                        <a class="small fw-semibold text-decoration-none" style="color: var(--dk-brand-text);" href="{{ route('admin.users.index') }}">
                            Lihat semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    @if ($latestUsers->isEmpty())
                        <p class="text-muted mb-0">Belum ada user.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="small">
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Daftar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($latestUsers as $u)
                                        <tr>
                                            <td class="fw-semibold">{{ $u->nama }}</td>
                                            <td class="text-muted">{{ $u->email }}</td>
                                            <td>
                                                <span class="{{ $u->role === 'admin' ? 'dk-badge-income' : 'dk-badge-accent' }}">
                                                    {{ $u->role }}
                                                </span>
                                            </td>
                                            <td class="text-muted dk-num">{{ $u->created_at?->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <div class="col-12 col-lg-6">
                <section class="dk-card p-4 h-100" aria-labelledby="heading-top-ai">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 id="heading-top-ai" class="h5 fw-bold mb-0">Monitoring AI (Top User)</h2>
                        <a class="small fw-semibold text-decoration-none" style="color: var(--dk-brand-text);" href="{{ route('admin.ai-usage.index') }}">
                            Detail <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    @if ($topAiUsers->isEmpty())
                        <p class="text-muted mb-0">Belum ada penggunaan AI.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="small">
                                        <th>User</th>
                                        <th class="text-end">Total Calls</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topAiUsers as $row)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $row->user->nama ?? 'User' }}</div>
                                                <div class="text-muted small">{{ $row->user->email ?? '-' }}</div>
                                            </td>
                                            <td class="text-end fw-semibold dk-num">{{ number_format($row->total_calls) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="mt-3 pt-3 border-top small text-muted" style="border-color: var(--dk-border) !important;">
                        Kategori default tersedia: <span class="fw-semibold dk-num">{{ number_format($defaultKategoriCount) }}</span>
                        (<a class="text-decoration-none fw-semibold" style="color: var(--dk-brand-text);" href="{{ route('admin.default-kategori.index') }}">kelola</a>)
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
