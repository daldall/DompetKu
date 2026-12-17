@extends('layouts.app')

@section('title', 'Transaksi - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1100px;">
        <x-page-header
            eyebrow="Arus Kas"
            title="Daftar Transaksi"
            subtitle="Catatan pemasukan dan pengeluaran terbaru Anda.">
            <x-slot:actions>
                <a href="{{ route('transaksi.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Transaksi</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        @if ($transactions->isEmpty())
            <div class="dk-card p-5 text-center text-muted">
                <i class="bi bi-cash-coin fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="mb-3">Belum ada transaksi yang tercatat.</p>
                <a href="{{ route('transaksi.create') }}" class="btn btn-success">Catat Transaksi Pertama</a>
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
                                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                                        <span><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $trx->tanggal->format('d M Y') }}</span>
                                        <span aria-hidden="true">&middot;</span>
                                        <span><i class="bi {{ $trx->category->ikon ?? 'bi-tag' }} me-1" aria-hidden="true"></i>{{ $trx->category->nama_kategori }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3 flex-shrink-0">
                                <span class="dk-num fw-bold fs-6 {{ $isPemasukan ? 'text-success' : 'text-danger' }}">
                                    {{ $isPemasukan ? '+' : '-' }}Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                                </span>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('transaksi.edit', $trx) }}"
                                        class="btn btn-outline-success dk-icon-btn"
                                        title="Edit transaksi"
                                        aria-label="Edit transaksi {{ $trx->judul }}">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('transaksi.destroy', $trx) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger dk-icon-btn"
                                            title="Hapus transaksi"
                                            aria-label="Hapus transaksi {{ $trx->judul }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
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
