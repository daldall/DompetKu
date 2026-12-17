@extends('layouts.app')

@section('title', 'Target Tabungan - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1100px;">
        <x-page-header
            eyebrow="Perencanaan"
            title="Target Tabungan"
            subtitle="Tetapkan sasaran dana dan catat setoran bertahap.">
            <x-slot:actions>
                <a href="{{ route('target.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Buat Target</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        @if ($targets->isEmpty())
            <div class="dk-card p-5 text-center text-muted">
                <i class="bi bi-bullseye fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="mb-3">Belum ada target tabungan.</p>
                <a href="{{ route('target.create') }}" class="btn btn-success">Buat Target Pertama</a>
            </div>
        @else
            <div class="row g-3 g-lg-4">
                @foreach ($targets as $target)
                    @php $persen = $target->progress; @endphp
                    <div class="col-12 col-md-6">
                        <article class="dk-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <span class="dk-icon-tile {{ $persen >= 100 ? 'dk-icon-tile-income' : '' }}"
                                            @if($persen < 100) style="background-color: var(--dk-accent-soft); color: var(--dk-accent);" @endif>
                                            <i class="bi {{ $target->ikon ?? 'bi-bullseye' }} fs-5" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <h2 class="h6 fw-bold mb-0 text-truncate">{{ $target->nama_target }}</h2>
                                            @if ($target->tanggal_target)
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Deadline {{ $target->tanggal_target->format('d M Y') }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="dk-num {{ $persen >= 100 ? 'dk-badge-income' : 'dk-badge-accent' }} flex-shrink-0">
                                        {{ $persen }}%
                                    </span>
                                </div>

                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-success js-progress-bar" role="progressbar"
                                        aria-label="Progres {{ $target->nama_target }}"
                                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}"
                                        data-progress="{{ $persen }}" style="width: 0%"></div>
                                </div>

                                <div class="d-flex justify-content-between small mb-1 dk-num">
                                    <span class="text-muted">Terkumpul</span>
                                    <span class="fw-semibold">Rp {{ number_format($target->terkumpul, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between small mb-3 dk-num">
                                    <span class="text-muted">Target</span>
                                    <span class="fw-semibold">Rp {{ number_format($target->target_nominal, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div>
                                <form action="{{ route('target.nabung', $target) }}" method="POST" class="mb-3" data-loading-form>
                                    @csrf
                                    <label for="target-nabung-{{ $target->id }}" class="visually-hidden">
                                        Nominal nabung untuk {{ $target->nama_target }}
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="target-nabung-{{ $target->id }}" name="jumlah" min="1"
                                            {{ $persen >= 100 ? 'disabled' : 'required' }}
                                            class="form-control dk-num"
                                            placeholder="{{ $persen >= 100 ? 'Target tercapai' : 'Jumlah nabung' }}">
                                        <button type="submit" class="btn btn-success px-3"
                                            {{ $persen >= 100 ? 'disabled' : '' }}
                                            data-loading-text="Menyimpan...">
                                            <i class="bi {{ $persen >= 100 ? 'bi-check-lg' : 'bi-plus-lg' }}" aria-hidden="true"></i>
                                            <span>{{ $persen >= 100 ? 'Selesai' : 'Nabung' }}</span>
                                        </button>
                                    </div>
                                </form>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('target.edit', $target) }}" class="btn btn-outline-success flex-fill">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('target.destroy', $target) }}" method="POST" class="flex-fill"
                                        onsubmit="return confirm('Yakin ingin menghapus target ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
