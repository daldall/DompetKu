@extends('layouts.app')

@section('title', 'Admin - Tambah Kategori Default - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar-admin')
@endsection

@php
    $iconOptions = ['bi-cart-fill', 'bi-bag-fill', 'bi-basket-fill', 'bi-shop', 'bi-cup-hot-fill', 'bi-fuel-pump-fill', 'bi-bus-front-fill', 'bi-house-door-fill', 'bi-briefcase-fill', 'bi-cash-stack', 'bi-wallet-fill', 'bi-credit-card-fill', 'bi-piggy-bank-fill', 'bi-tag-fill'];
@endphp

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Konsol Admin"
            title="Tambah Kategori Default"
            subtitle="Tambahkan kategori bawaan untuk pengguna baru." />

        <x-flash-alerts />

        <div class="dk-card p-4">
            <form action="{{ route('admin.default-kategori.store') }}" method="POST" data-loading-form>
                @csrf

                <div class="mb-4">
                    <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                        <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                            class="form-control" placeholder="Contoh: Makan, Gaji, Transport">
                    </div>
                </div>

                <div class="mb-4">
                    <span class="form-label fw-semibold small d-block">Pilih Ikon</span>
                    <x-icon-picker name="ikon" :selected="old('ikon', 'bi-tag-fill')" :icons="$iconOptions" />
                </div>

                <div class="mb-4">
                    <span class="form-label fw-semibold small d-block">Tipe Kategori</span>
                    <x-type-picker name="warna" :selected="old('warna', 'success')" />
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success" data-loading-text="Menyimpan...">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Kategori Default</span>
                    </button>
                    <a href="{{ route('admin.default-kategori.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
