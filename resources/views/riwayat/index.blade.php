@extends('layouts.app')

@section('title', 'Riwayat Transaksi - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1100px;">
        <x-page-header
            eyebrow="Arsip"
            title="Riwayat Transaksi"
            subtitle="Saring catatan transaksi berdasarkan kata kunci, tipe, atau tanggal, lalu ekspor rekap bulanan.">
            <x-slot:actions>
                <div class="dk-card px-3 py-2 d-inline-flex align-items-center gap-2">
                    <span class="text-muted small">Total Transaksi:</span>
                    <strong class="dk-num">{{ number_format($totalTransaksi, 0, ',', '.') }}</strong>
                </div>
            </x-slot:actions>
        </x-page-header>

        {{-- Filter & Export --}}
        <div class="dk-card p-3 p-sm-4 mb-4">
            <form action="{{ route('riwayat.index') }}" method="GET" data-loading-form>
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="filter-search" class="form-label small text-muted mb-1">Cari Judul</label>
                        <input
                            type="text"
                            id="filter-search"
                            name="search"
                            class="form-control form-control-sm"
                            placeholder="Cari judul..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="filter-tipe" class="form-label small text-muted mb-1">Tipe</label>
                        <select id="filter-tipe" name="tipe" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="pemasukan" {{ request('tipe') === 'pemasukan' ? 'selected' : '' }}>
                                Pemasukan
                            </option>
                            <option value="pengeluaran" {{ request('tipe') === 'pengeluaran' ? 'selected' : '' }}>
                                Pengeluaran
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="filter-dari" class="form-label small text-muted mb-1">Dari</label>
                        <input
                            type="date"
                            id="filter-dari"
                            name="tanggal_dari"
                            class="form-control form-control-sm"
                            value="{{ request('tanggal_dari') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="filter-sampai" class="form-label small text-muted mb-1">Sampai</label>
                        <input
                            type="date"
                            id="filter-sampai"
                            name="tanggal_sampai"
                            class="form-control form-control-sm"
                            value="{{ request('tanggal_sampai') }}">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-sm flex-fill" data-loading-text="Memuat...">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                            <span>Reset</span>
                        </a>
                    </div>
                </div>
            </form>

            <hr class="my-3" style="border-color: var(--dk-border);">

            {{-- Export --}}
            <form action="{{ route('riwayat.export') }}" method="GET"
                class="d-flex align-items-center gap-2 flex-wrap">
                @php
                    $namaBulan = [
                        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                    ];
                @endphp
                <span class="small text-muted fw-semibold me-1">
                    <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i>Export Bulanan:
                </span>
                <label for="export-bulan" class="visually-hidden">Pilih bulan export</label>
                <select id="export-bulan" name="bulan" class="form-select form-select-sm" style="width: auto;">
                    @foreach ($namaBulan as $num => $nama)
                        <option value="{{ $num }}" {{ now()->month == $num ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
                <label for="export-tahun" class="visually-hidden">Pilih tahun export</label>
                <select id="export-tahun" name="tahun" class="form-select form-select-sm" style="width: auto;">
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-outline-success btn-sm" aria-label="Unduh laporan Excel">
                    <i class="bi bi-download" aria-hidden="true"></i>
                    <span>Unduh</span>
                </button>
            </form>
        </div>

        {{-- List transaksi --}}
        @if ($transactions->isEmpty())
            <div class="dk-card p-5 text-center text-muted">
                <i class="bi bi-clock-history fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="mb-0">Belum ada transaksi yang sesuai filter.</p>
            </div>
        @else
            <div class="dk-sheet">
                @foreach ($transactions as $trx)
                    @php $isPemasukan = $trx->tipe === 'pemasukan'; @endphp
                    <article class="dk-sheet-row">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="dk-icon-tile {{ $isPemasukan ? 'dk-icon-tile-income' : 'dk-icon-tile-expense' }}">
                                    <i class="bi {{ $isPemasukan ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }} fs-5" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <a href="{{ route('transaksi.show', $trx) }}" class="fw-semibold text-decoration-none text-truncate" style="color: var(--dk-ink);">
                                            {{ $trx->judul }}
                                        </a>
                                        <span class="{{ $isPemasukan ? 'dk-badge-income' : 'dk-badge-expense' }}">
                                            {{ ucfirst($trx->tipe) }}
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                        <span><i class="bi bi-tag me-1" aria-hidden="true"></i>{{ $trx->category->nama_kategori }}</span>
                                        <span aria-hidden="true">&middot;</span>
                                        <span><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $trx->tanggal->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3 flex-shrink-0">
                                <span class="dk-num fw-bold {{ $isPemasukan ? 'text-success' : 'text-danger' }}">
                                    {{ $isPemasukan ? '+' : '-' }}Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                                </span>
                                <a href="{{ route('transaksi.show', $trx) }}"
                                    class="btn btn-outline-success dk-icon-btn"
                                    title="Lihat detail"
                                    aria-label="Lihat detail transaksi {{ $trx->judul }}">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($transactions->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
