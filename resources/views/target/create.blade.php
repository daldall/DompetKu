@extends('layouts.app')

@section('title', 'Buat Target - DompetKu')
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
            eyebrow="Perencanaan"
            title="Buat Target Baru"
            subtitle="Tentukan nominal sasaran tabungan dan deadline jika ada." />

        <x-flash-alerts />

        <div class="dk-card p-4">
            <form action="{{ route('target.store') }}" method="POST" data-loading-form>
                @csrf

                <div class="mb-4">
                    <label for="nama_target" class="form-label fw-semibold small">Nama Target</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bullseye" aria-hidden="true"></i></span>
                        <input type="text" id="nama_target" name="nama_target" value="{{ old('nama_target') }}"
                            required class="form-control" placeholder="Contoh: Beli Laptop Baru">
                    </div>
                </div>

                <div class="mb-4">
                    <span class="form-label fw-semibold small d-block">Pilih Ikon</span>
                    <x-icon-picker name="ikon" :selected="old('ikon', 'bi-bullseye')" :icons="$iconOptions" />
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="target_nominal" class="form-label fw-semibold small">Target Nominal (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="target_nominal" name="target_nominal"
                                value="{{ old('target_nominal') }}" required min="1" class="form-control dk-num"
                                placeholder="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="terkumpul" class="form-label fw-semibold small">
                            Jumlah Terkumpul (Rp) <span class="text-muted fw-normal">(opsional)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="terkumpul" name="terkumpul" value="{{ old('terkumpul', 0) }}"
                                min="0" class="form-control dk-num" placeholder="0">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="tanggal_target" class="form-label fw-semibold small">
                        Deadline <span class="text-muted fw-normal">(opsional)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar" aria-hidden="true"></i></span>
                        <input type="date" id="tanggal_target" name="tanggal_target"
                            value="{{ old('tanggal_target') }}" class="form-control">
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success" data-loading-text="Menyimpan...">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Target</span>
                    </button>
                    <a href="{{ route('target.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
