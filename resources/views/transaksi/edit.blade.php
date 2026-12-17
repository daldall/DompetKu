@extends('layouts.app')

@section('title', 'Edit Transaksi - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Arus Kas"
            title="Edit Transaksi"
            subtitle="Perbarui rincian transaksi yang sudah tercatat." />

        <x-flash-alerts />

        <div class="dk-card p-4">
            <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" data-loading-form>
                @csrf @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold small">Judul</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-pencil" aria-hidden="true"></i></span>
                        <input type="text" id="judul" name="judul"
                            value="{{ old('judul', $transaksi->judul) }}" required maxlength="255" class="form-control">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tipe" class="form-label fw-semibold small">Tipe Transaksi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-arrow-left-right" aria-hidden="true"></i></span>
                            <select id="tipe" name="tipe" required class="form-select">
                                <option value="pemasukan"
                                    {{ old('tipe', $transaksi->tipe) === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="pengeluaran"
                                    {{ old('tipe', $transaksi->tipe) === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold small">Kategori</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="category_id" name="category_id" required class="form-select">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" data-warna="{{ $cat->warna }}"
                                        data-saldo="{{ $cat->saldo }}"
                                        {{ old('category_id', $transaksi->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jumlah" class="form-label fw-semibold small">Jumlah (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="jumlah" name="jumlah"
                                value="{{ old('jumlah', $transaksi->jumlah) }}" required min="1" max="999999999999"
                                class="form-control dk-num">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold small">Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar" aria-hidden="true"></i></span>
                            <input type="date" id="tanggal" name="tanggal"
                                value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                                class="form-control">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label fw-semibold small">
                        Keterangan <span class="text-muted fw-normal">(opsional)</span>
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000" class="form-control" placeholder="Catatan tambahan...">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success" data-loading-text="Memperbarui...">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
