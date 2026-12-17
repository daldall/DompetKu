@extends('layouts.app')

@section('title', 'Dashboard - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@php
    $totalFlow = max(0, $pemasukan) + max(0, $pengeluaran);
    $incomeShare = $totalFlow > 0 ? round((max(0, $pemasukan) / $totalFlow) * 100) : 50;
    $expenseShare = $totalFlow > 0 ? 100 - $incomeShare : 50;
@endphp

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1180px;">
        <x-page-header
            eyebrow="Ringkasan"
            title="Buku Kas Anda"
            subtitle="Pantau saldo bersih, proporsi arus kas, dan target tabungan Anda.">
            <x-slot:actions>
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Catat Transaksi</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        {{-- Top Row: Saldo Bersih Focus + Pemasukan / Pengeluaran --}}
        <div class="row g-3 g-lg-4 mb-4">
            <div class="col-12 col-xl-6">
                <div class="{{ $saldo >= 0 ? 'dk-card-focus' : 'dk-card border-2' }} p-4 h-100 d-flex flex-column justify-content-between"
                    @if($saldo < 0) style="border-color: var(--dk-danger-text) !important;" @endif>
                    <div>
                        <span class="small fw-semibold d-block mb-2 {{ $saldo >= 0 ? 'dk-muted-on-brand' : 'text-danger' }}">
                            Saldo Bersih Saat Ini
                        </span>
                        <div class="dk-display dk-num fw-semibold mb-3" style="font-size: clamp(1.9rem, 3.2vw, 2.5rem); line-height: 1.12;">
                            Rp {{ number_format($saldo, 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <div class="dk-ratio-track mb-2" style="background-color: {{ $saldo >= 0 ? 'rgba(255,255,255,0.18)' : 'var(--dk-surface-muted)' }};" aria-hidden="true">
                            <div class="dk-ratio-income" style="width: {{ $incomeShare }}%;"></div>
                            <div class="dk-ratio-expense" style="width: {{ $expenseShare }}%;"></div>
                        </div>
                        <div class="d-flex justify-content-between small dk-num {{ $saldo >= 0 ? 'dk-muted-on-brand' : 'text-muted' }}">
                            <span>Rasio Masuk {{ $incomeShare }}%</span>
                            <span>Keluar {{ $expenseShare }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dk-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-semibold">Total Pemasukan</span>
                        <span class="dk-icon-tile dk-icon-tile-income" style="width: 38px; height: 38px;">
                            <i class="bi bi-arrow-down-left" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div>
                        <div class="dk-num fw-bold fs-4 text-success mb-1">
                            Rp {{ number_format($pemasukan, 0, ',', '.') }}
                        </div>
                        <span class="small text-muted">Akumulasi dana masuk</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="dk-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-semibold">Total Pengeluaran</span>
                        <span class="dk-icon-tile dk-icon-tile-expense" style="width: 38px; height: 38px;">
                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div>
                        <div class="dk-num fw-bold fs-4 text-danger mb-1">
                            Rp {{ number_format($pengeluaran, 0, ',', '.') }}
                        </div>
                        <span class="small text-muted">Akumulasi dana keluar</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Split: Chart Left + Targets Right --}}
        <div class="row g-4 align-items-start">
            <div class="col-12 {{ $targets->isNotEmpty() ? 'col-lg-7' : '' }}">
                <section class="dk-card p-4 h-100" aria-labelledby="heading-expense-chart">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 id="heading-expense-chart" class="h5 fw-bold mb-0">Statistik Pengeluaran Kategori</h2>
                        <a href="{{ route('riwayat.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--dk-brand-text);">
                            Lihat Riwayat <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    @if ($pengeluaranKategori->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-pie-chart fs-2 d-block mb-2" aria-hidden="true"></i>
                            <p class="mb-2">Belum ada data pengeluaran untuk ditampilkan.</p>
                            <a href="{{ route('transaksi.create') }}" class="btn btn-outline-success btn-sm">Catat Pengeluaran Pertama</a>
                        </div>
                    @else
                        <div style="height: 310px; display: flex; justify-content: center;">
                            <canvas id="expenseChart" aria-label="Grafik proporsi pengeluaran per kategori" role="img"></canvas>
                        </div>
                    @endif
                </section>
            </div>

            @if ($targets->isNotEmpty())
                <div class="col-12 col-lg-5">
                    <section class="dk-sheet" aria-labelledby="heading-targets">
                        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--dk-border) !important;">
                            <h2 id="heading-targets" class="h5 fw-bold mb-0">Target Tabungan</h2>
                            <a href="{{ route('target.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--dk-brand-text);">
                                Lihat Semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>

                        @foreach ($targets as $target)
                            @php $persen = $target->progress; @endphp
                            <div class="dk-sheet-row">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="dk-icon-tile dk-icon-tile-income" style="width: 34px; height: 34px;">
                                            <i class="bi {{ $target->ikon ?? 'bi-bullseye' }}" aria-hidden="true"></i>
                                        </span>
                                        <h3 class="h6 fw-semibold mb-0 text-truncate">{{ $target->nama_target }}</h3>
                                    </div>
                                    <span class="dk-num {{ $persen >= 100 ? 'dk-badge-income' : 'dk-badge-accent' }} flex-shrink-0">
                                        {{ $persen }}%
                                    </span>
                                </div>

                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-success js-progress-bar" role="progressbar"
                                        aria-label="Progres {{ $target->nama_target }}"
                                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}"
                                        data-progress="{{ $persen }}" style="width: 0%"></div>
                                </div>

                                <div class="d-flex justify-content-between small mb-2 dk-num text-muted">
                                    <span>Rp {{ number_format($target->terkumpul, 0, ',', '.') }}</span>
                                    <span>Target: Rp {{ number_format($target->target_nominal, 0, ',', '.') }}</span>
                                </div>

                                <form action="{{ route('target.nabung', $target) }}" method="POST" data-loading-form>
                                    @csrf
                                    <input type="hidden" name="from" value="dashboard">
                                    <label for="dash-nabung-{{ $target->id }}" class="visually-hidden">
                                        Nominal setoran untuk {{ $target->nama_target }}
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="dash-nabung-{{ $target->id }}" name="jumlah" min="1"
                                            {{ $persen >= 100 ? 'disabled' : 'required' }}
                                            class="form-control dk-num"
                                            placeholder="{{ $persen >= 100 ? 'Target tercapai' : 'Setor tabungan' }}">
                                        <button type="submit" class="btn btn-success px-3"
                                            {{ $persen >= 100 ? 'disabled' : '' }}
                                            aria-label="{{ $persen >= 100 ? 'Target tercapai' : 'Tambah tabungan ke ' . $target->nama_target }}"
                                            data-loading-text="...">
                                            <i class="bi {{ $persen >= 100 ? 'bi-check-lg' : 'bi-plus-lg' }}" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </section>
                </div>
            @endif
        </div>
    </div>

    {{-- Floating Bottom-Right Pop-up Shortcut Foto Struk --}}
    <div class="dk-fab-wrap" role="region" aria-label="Shortcut foto struk">
        <div id="strukPopupCard" class="dk-fab-popup" role="dialog" aria-labelledby="strukPopupTitle" aria-modal="false">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="dk-icon-tile dk-icon-tile-income" style="width: 34px; height: 34px;">
                        <i class="bi bi-camera" aria-hidden="true"></i>
                    </span>
                    <h2 id="strukPopupTitle" class="h6 fw-bold mb-0">Foto Struk (AI)</h2>
                </div>
                <button type="button" id="strukPopupClose" class="btn btn-outline-secondary dk-icon-btn"
                    aria-label="Tutup pop-up foto struk">
                    <i class="bi bi-x-lg small" aria-hidden="true"></i>
                </button>
            </div>
            <p class="text-muted small mb-3">
                Unggah foto struk belanja untuk isi tipe, nominal, dan keterangan secara otomatis.
            </p>
            <div class="d-grid gap-2">
                <a href="{{ route('transaksi.create', ['scan' => 1]) }}#scan-struk" class="btn btn-success btn-sm w-100">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>Upload Foto Struk</span>
                </a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <span>Catat Manual</span>
                </a>
            </div>
        </div>

        <button type="button" id="strukPopupToggle" class="btn btn-success dk-fab-trigger"
            aria-expanded="true" aria-controls="strukPopupCard">
            <i class="bi bi-camera" aria-hidden="true"></i>
            <span>Foto Struk</span>
        </button>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script type="application/json" id="expenseChartData">@json($pengeluaranKategori)</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Floating Scan Struk Pop-up toggle
        const popupCard = document.getElementById('strukPopupCard');
        const popupToggle = document.getElementById('strukPopupToggle');
        const popupClose = document.getElementById('strukPopupClose');
        const POPUP_KEY = 'dompetku-struk-popup-closed';

        if (popupCard && popupToggle) {
            const setOpen = (open) => {
                popupCard.classList.toggle('d-none', !open);
                popupToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                try {
                    if (open) sessionStorage.removeItem(POPUP_KEY);
                    else sessionStorage.setItem(POPUP_KEY, '1');
                } catch (e) {}
            };

            try {
                if (sessionStorage.getItem(POPUP_KEY) === '1') {
                    setOpen(false);
                }
            } catch (e) {}

            popupToggle.addEventListener('click', () => {
                const isHidden = popupCard.classList.contains('d-none');
                setOpen(isHidden);
            });

            if (popupClose) {
                popupClose.addEventListener('click', () => {
                    setOpen(false);
                    popupToggle.focus();
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !popupCard.classList.contains('d-none')) {
                    setOpen(false);
                    popupToggle.focus();
                }
            });
        }
        const ctx = document.getElementById('expenseChart');
        if (!ctx || typeof Chart === 'undefined') return;

        const dataEl = document.getElementById('expenseChartData');
        const chartData = dataEl ? JSON.parse(dataEl.textContent || '[]') : [];
        if (!chartData.length) return;

        const styles = getComputedStyle(document.documentElement);
        const inkMuted = styles.getPropertyValue('--dk-ink-muted').trim() || '#4E5D56';
        const surface = styles.getPropertyValue('--dk-surface').trim() || '#FFFFFF';

        const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);

        const labels = chartData.map(item => item.label);
        const data = chartData.map(item => item.total);

        const palette = [
            '#0F4634', '#B07E2E', '#2E7D5B', '#B42318', '#52796F',
            '#D97706', '#354F52', '#8C3B2B', '#6B705C', '#1D4E89'
        ];
        const colorsToUse = labels.map((_, index) => palette[index % palette.length]);

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colorsToUse,
                    borderColor: surface,
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: inkMuted,
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label ? context.label + ': ' : '';
                                return context.parsed !== null ? label + formatRupiah(context.parsed) : label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
