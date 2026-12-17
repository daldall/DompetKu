@extends('layouts.app')

@section('title', 'Detail Transaksi - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Arus Kas"
            title="Detail Transaksi"
            subtitle="Ringkasan lengkap satu entri buku kas." />

        <div class="dk-card p-4">
            <div class="pb-3 mb-3 border-bottom" style="border-color: var(--dk-border) !important;">
                <span class="text-muted small fw-semibold d-block mb-1">Judul Transaksi</span>
                <h2 class="h5 fw-bold mb-0">{{ $transaksi->judul }}</h2>
            </div>

            <div class="pb-3 mb-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--dk-border) !important;">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Nominal</span>
                    <span class="dk-display dk-num fs-3 fw-semibold {{ $transaksi->tipe === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                        {{ $transaksi->tipe === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                    </span>
                </div>
                <div>
                    @if ($transaksi->tipe === 'pemasukan')
                        <span class="dk-badge-income">
                            <i class="bi bi-arrow-down-left me-1" aria-hidden="true"></i>Pemasukan
                        </span>
                    @else
                        <span class="dk-badge-expense">
                            <i class="bi bi-arrow-up-right me-1" aria-hidden="true"></i>Pengeluaran
                        </span>
                    @endif
                </div>
            </div>

            <div class="row g-3 pb-3 mb-3 border-bottom" style="border-color: var(--dk-border) !important;">
                <div class="col-sm-6">
                    <span class="text-muted small fw-semibold d-block mb-1">Kategori</span>
                    <span class="fw-semibold">
                        <i class="bi {{ $transaksi->category->ikon ?? 'bi-tag' }} me-1" aria-hidden="true"></i>
                        {{ $transaksi->category->nama_kategori }}
                    </span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small fw-semibold d-block mb-1">Tanggal</span>
                    <span class="fw-semibold">
                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                        {{ $transaksi->tanggal->format('d F Y') }}
                    </span>
                </div>
            </div>

            <div>
                <span class="text-muted small fw-semibold d-block mb-1">Keterangan</span>
                <p class="mb-0 {{ $transaksi->keterangan ? '' : 'text-muted fst-italic' }}">
                    {{ $transaksi->keterangan ?? 'Tidak ada keterangan.' }}
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-success">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                <span>Edit</span>
            </a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
            <form action="{{ route('transaksi.destroy', $transaksi) }}" method="POST" class="ms-auto"
                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash3" aria-hidden="true"></i>
                    <span>Hapus</span>
                </button>
            </form>
        </div>
    </div>
@endsection
