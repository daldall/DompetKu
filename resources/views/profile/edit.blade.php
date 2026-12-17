@extends('layouts.app')

@section('title', 'Edit Profil - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Akun"
            title="Edit Profil"
            subtitle="Perbarui nama tampilan, alamat email, atau catatan bio Anda." />

        <x-flash-alerts />

        <div class="dk-card p-4">
            <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-person-gear text-success" aria-hidden="true"></i>
                <span>Informasi Profil</span>
            </h2>

            <form action="{{ route('profile.update') }}" method="POST" data-loading-form>
                @csrf @method('PUT')

                <div class="mb-3">
                    <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                        class="form-control" placeholder="Nama lengkap">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                        required class="form-control" placeholder="Email">
                </div>

                <div class="mb-4">
                    <label for="bio" class="form-label small fw-semibold">
                        Bio <span class="text-muted fw-normal">(opsional)</span>
                    </label>
                    <textarea id="bio" name="bio" rows="3" class="form-control"
                        placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-success" data-loading-text="Menyimpan...">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
