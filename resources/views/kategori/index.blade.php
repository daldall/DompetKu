@extends('layouts.app')

@section('title', 'Kategori - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1100px;">
        <x-page-header
            eyebrow="Pos Keuangan"
            title="Kategori"
            subtitle="Kelompokkan sumber pemasukan dan pos pengeluaran Anda.">
            <x-slot:actions>
                <a href="{{ route('kategori.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Kategori</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        @if ($categories->isEmpty())
            <div class="dk-card p-5 text-center text-muted">
                <i class="bi bi-tags fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="mb-3">Belum ada kategori. Tambahkan kategori pertama Anda.</p>
                <a href="{{ route('kategori.create') }}" class="btn btn-success">Tambah Kategori</a>
            </div>
        @else
            <div class="dk-sheet">
                @foreach ($categories as $kategori)
                    @php $isIncome = $kategori->warna === 'success'; @endphp
                    <article class="dk-sheet-row d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <span class="dk-icon-tile {{ $isIncome ? 'dk-icon-tile-income' : 'dk-icon-tile-expense' }}">
                                <i class="bi {{ $kategori->ikon ?? 'bi-tag-fill' }} fs-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h2 class="h6 fw-semibold mb-0 text-truncate">{{ $kategori->nama_kategori }}</h2>
                                @if ($isIncome)
                                    <small class="text-muted dk-num">
                                        Saldo:
                                        <span class="fw-semibold {{ $kategori->saldo >= 0 ? 'text-success' : 'text-danger' }}">
                                            Rp {{ number_format($kategori->saldo, 0, ',', '.') }}
                                        </span>
                                    </small>
                                @else
                                    <small class="text-muted">
                                        Tipe: <span class="fw-semibold text-danger">Pengeluaran</span>
                                    </small>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="{{ route('kategori.edit', $kategori) }}"
                                class="btn btn-outline-success dk-icon-btn"
                                title="Edit kategori"
                                aria-label="Edit kategori {{ $kategori->nama_kategori }}">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $kategori) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger dk-icon-btn"
                                    title="Hapus kategori"
                                    aria-label="Hapus kategori {{ $kategori->nama_kategori }}">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($categories->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
