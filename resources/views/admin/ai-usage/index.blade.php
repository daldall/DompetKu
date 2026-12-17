@extends('layouts.app')

@section('title', 'Admin - AI Usage - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar-admin')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 1180px;">
        <x-page-header
            eyebrow="Konsol Admin"
            title="Monitoring AI (Gemini)"
            subtitle="Statistik pemanggilan fitur AI tanpa menyimpan gambar struk maupun konten OCR.">
            <x-slot:actions>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Total Calls</div>
                    <div class="dk-display dk-num fw-semibold fs-4">{{ number_format($totalCalls) }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Success</div>
                    <div class="dk-display dk-num fw-semibold fs-4 text-success">{{ number_format($successCalls) }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="dk-card p-3 h-100">
                    <div class="text-muted small fw-semibold mb-1">Failed</div>
                    <div class="dk-display dk-num fw-semibold fs-4 text-danger">{{ number_format($failedCalls) }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <section class="dk-card p-4 h-100" aria-labelledby="heading-ai-by-day">
                    <h2 id="heading-ai-by-day" class="h5 fw-bold mb-3">Calls per Hari (14 hari terakhir)</h2>
                    <div style="height: 260px;">
                        <canvas id="aiByDayChart" aria-label="Grafik jumlah pemanggilan AI per hari" role="img"></canvas>
                    </div>
                    <script type="application/json" id="aiByDayData">@json($byDay)</script>
                </section>
            </div>

            <div class="col-12 col-lg-6">
                <section class="dk-card p-4 h-100" aria-labelledby="heading-ai-summary">
                    <h2 id="heading-ai-summary" class="h5 fw-bold mb-3">Ringkas per Fitur</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr class="small">
                                    <th>Fitur</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Success</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($byFeature as $row)
                                    <tr>
                                        <td class="fw-semibold">{{ $row->feature }}</td>
                                        <td class="text-end dk-num">{{ number_format($row->total) }}</td>
                                        <td class="text-end dk-num text-success">{{ number_format($row->success_total) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <h3 class="h6 fw-bold mb-2">Top User (berdasarkan jumlah calls)</h3>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="small">
                                        <th>User</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topUsers as $row)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $row->user->nama ?? 'User' }}</div>
                                                <div class="text-muted small">{{ $row->user->email ?? '-' }}</div>
                                            </td>
                                            <td class="text-end fw-semibold dk-num">{{ number_format($row->total) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Belum ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12">
                <section class="dk-card p-4" aria-labelledby="heading-ai-logs">
                    <h2 id="heading-ai-logs" class="h5 fw-bold mb-3">Log Terbaru (metadata saja)</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="small">
                                    <th>User</th>
                                    <th>Fitur</th>
                                    <th>Model</th>
                                    <th>API</th>
                                    <th class="text-end">HTTP</th>
                                    <th class="text-end">Status</th>
                                    <th class="text-end">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestLogs as $log)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $log->user->nama ?? 'User' }}</div>
                                            <div class="text-muted small">{{ $log->user->email ?? '-' }}</div>
                                        </td>
                                        <td class="fw-semibold">{{ $log->feature }}</td>
                                        <td class="text-muted">{{ $log->model ?? '-' }}</td>
                                        <td class="text-muted">{{ $log->api_version ?? '-' }}</td>
                                        <td class="text-end dk-num">{{ $log->status_code ?? '-' }}</td>
                                        <td class="text-end">
                                            <span class="{{ $log->success ? 'dk-badge-income' : 'dk-badge-expense' }}">
                                                {{ $log->success ? 'success' : ($log->error_type ?? 'failed') }}
                                            </span>
                                        </td>
                                        <td class="text-end text-muted dk-num">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada log.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info mt-4 mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check flex-shrink-0" aria-hidden="true"></i>
                        <small>Privasi: sistem hanya menyimpan metadata (fitur/model/api/status), tidak menyimpan gambar struk, prompt, atau teks hasil OCR.</small>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('aiByDayChart');
        if (!ctx || typeof Chart === 'undefined') return;

        const dataEl = document.getElementById('aiByDayData');
        const rows = dataEl ? JSON.parse(dataEl.textContent || '[]') : [];

        const styles = getComputedStyle(document.documentElement);
        const brandText = styles.getPropertyValue('--dk-brand-text').trim() || '#134E3A';
        const inkMuted = styles.getPropertyValue('--dk-ink-muted').trim() || '#4C5B54';
        const border = styles.getPropertyValue('--dk-border').trim() || '#DFDBD0';

        const labels = rows.map(r => r.day);
        const totals = rows.map(r => r.total);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'AI Calls',
                        data: totals,
                        borderColor: brandText,
                        backgroundColor: 'rgba(34, 130, 96, 0.18)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: inkMuted },
                        grid: { color: border },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: inkMuted },
                        grid: { color: border },
                    },
                },
                plugins: {
                    legend: { display: false },
                },
            },
        });
    });
</script>
@endsection
