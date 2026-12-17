@extends('layouts.app')

@section('title', 'Edit Kategori - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@php
    $iconOptions = ['bi-cart-fill', 'bi-bag-fill', 'bi-basket-fill', 'bi-shop', 'bi-cup-hot-fill', 'bi-egg-fried', 'bi-fuel-pump-fill', 'bi-bus-front-fill', 'bi-car-front-fill', 'bi-bicycle', 'bi-airplane-fill', 'bi-train-front-fill', 'bi-house-door-fill', 'bi-building-fill', 'bi-lightbulb-fill', 'bi-droplet-fill', 'bi-wifi', 'bi-phone-fill', 'bi-laptop-fill', 'bi-tv-fill', 'bi-controller', 'bi-film', 'bi-music-note-beamed', 'bi-book-fill', 'bi-mortarboard-fill', 'bi-briefcase-fill', 'bi-cash-stack', 'bi-wallet-fill', 'bi-credit-card-fill', 'bi-piggy-bank-fill', 'bi-gift-fill', 'bi-heart-fill', 'bi-star-fill', 'bi-trophy-fill', 'bi-hospital-fill', 'bi-capsule', 'bi-scissors', 'bi-palette-fill', 'bi-tools', 'bi-wrench-adjustable', 'bi-tag-fill', 'bi-gem', 'bi-flower1', 'bi-tree-fill'];
@endphp

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Pos Keuangan"
            title="Edit Kategori"
            subtitle="Ubah nama, ikon, atau tipe kategori." />

        <x-flash-alerts />

        <div class="dk-card p-4">
            <form action="{{ route('kategori.update', $kategori) }}" method="POST" data-loading-form>
                @csrf @method('PUT')

                <div class="mb-4">
                    <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                        <input type="text" id="nama_kategori" name="nama_kategori"
                            value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="form-control">
                    </div>
                </div>

                <div class="mb-4">
                    <span class="form-label fw-semibold small d-block">Pilih Ikon</span>
                    <x-icon-picker name="ikon" :selected="old('ikon', $kategori->ikon)" :icons="$iconOptions" />
                </div>

                <div class="mb-4">
                    <span class="form-label fw-semibold small d-block">Tipe Kategori</span>
                    <x-type-picker name="warna" :selected="old('warna', $kategori->warna)" />
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success" data-loading-text="Memperbarui...">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
