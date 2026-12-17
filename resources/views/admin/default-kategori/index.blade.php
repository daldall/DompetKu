@extends('layouts.app')

@section('title', 'Admin - Kategori Default - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar-admin')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1100px;">
        <x-page-header
            eyebrow="Konsol Admin"
            title="Kategori Default"
            subtitle="Daftar kategori awal yang otomatis disalin saat pengguna baru mendaftar.">
            <x-slot:actions>
                <a href="{{ route('admin.default-kategori.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Kategori</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        <div class="dk-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small">
                            <th class="ps-4">Kategori</th>
                            <th>Tipe</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $kategori)
                            @php $isIncome = $kategori->warna === 'success'; @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="dk-icon-tile {{ $isIncome ? 'dk-icon-tile-income' : 'dk-icon-tile-expense' }}" style="width: 36px; height: 36px;">
                                            <i class="bi {{ $kategori->ikon }}" aria-hidden="true"></i>
                                        </span>
                                        <span class="fw-semibold">{{ $kategori->nama_kategori }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="{{ $isIncome ? 'dk-badge-income' : 'dk-badge-expense' }}">
                                        {{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.default-kategori.destroy', $kategori) }}" method="POST"
                                        onsubmit="return confirm('Hapus kategori default ini? (Tidak mengubah kategori user yang sudah terlanjur dibuat)')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger dk-icon-btn"
                                            title="Hapus kategori default"
                                            aria-label="Hapus kategori default {{ $kategori->nama_kategori }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada kategori default.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="d-flex justify-content-center my-3">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <div class="alert alert-info mt-4 mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-info-circle flex-shrink-0" aria-hidden="true"></i>
            <small>Kategori default akan disalin otomatis saat user baru melakukan registrasi.</small>
        </div>
    </div>
@endsection
