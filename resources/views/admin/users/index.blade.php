@extends('layouts.app')

@section('title', 'Admin - Users - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar-admin')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1180px;">
        <x-page-header
            eyebrow="Konsol Admin"
            title="Manajemen User"
            subtitle="Daftar akun terdaftar beserta ringkasan aktivitas metadata.">
            <x-slot:actions>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Total User</div>
                    <div class="dk-display dk-num fw-semibold fs-4">{{ number_format($users->total()) }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Total Transaksi Global</div>
                    <div class="dk-display dk-num fw-semibold fs-4">{{ number_format($totalTransactionsGlobal) }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Total AI Calls Global</div>
                    <div class="dk-display dk-num fw-semibold fs-4">{{ number_format($totalAiCallsGlobal) }}</div>
                </div>
            </div>
        </div>

        <div class="dk-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small">
                            <th class="ps-4">Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Transaksi</th>
                            <th class="text-end pe-4">Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $u->nama }}</td>
                                <td class="text-muted">{{ $u->email }}</td>
                                <td>
                                    <span class="{{ $u->role === 'admin' ? 'dk-badge-income' : 'dk-badge-accent' }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="text-end dk-num">{{ number_format($u->transactions_count) }}</td>
                                <td class="text-end pe-4 text-muted dk-num">{{ $u->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="d-flex justify-content-center my-3">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <div class="alert alert-info mt-4 mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-shield-check flex-shrink-0" aria-hidden="true"></i>
            <small>Privasi: halaman ini hanya menampilkan metadata (nama, email, jumlah transaksi), bukan isi transaksi.</small>
        </div>
    </div>
@endsection
