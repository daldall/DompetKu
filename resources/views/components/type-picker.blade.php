@props([
    'name' => 'warna',
    'selected' => 'success',
])

<div>
    <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="{{ $selected }}" required>
    <div class="row g-3" data-type-picker="{{ $name }}" role="group" aria-label="Pilih tipe kategori">
        <div class="col-12 col-md-6">
            @php $isIncome = $selected === 'success'; @endphp
            <button type="button" data-warna="success"
                class="dk-type-choice warna-pilih {{ $isIncome ? 'is-selected-income' : '' }}"
                aria-pressed="{{ $isIncome ? 'true' : 'false' }}">
                <span class="dk-icon-tile dk-icon-tile-income">
                    <i class="bi bi-arrow-down-left fs-5" aria-hidden="true"></i>
                </span>
                <span class="flex-grow-1">
                    <span class="fw-semibold d-block">Pemasukan</span>
                    <small class="text-muted">Uang masuk, seperti gaji atau bonus</small>
                </span>
                <i class="bi bi-check-circle-fill text-success js-type-check {{ $isIncome ? '' : 'd-none' }}" aria-hidden="true"></i>
            </button>
        </div>
        <div class="col-12 col-md-6">
            @php $isExpense = $selected === 'danger'; @endphp
            <button type="button" data-warna="danger"
                class="dk-type-choice warna-pilih {{ $isExpense ? 'is-selected-expense' : '' }}"
                aria-pressed="{{ $isExpense ? 'true' : 'false' }}">
                <span class="dk-icon-tile dk-icon-tile-expense">
                    <i class="bi bi-arrow-up-right fs-5" aria-hidden="true"></i>
                </span>
                <span class="flex-grow-1">
                    <span class="fw-semibold d-block">Pengeluaran</span>
                    <small class="text-muted">Uang keluar, seperti makan atau tagihan</small>
                </span>
                <i class="bi bi-check-circle-fill text-danger js-type-check {{ $isExpense ? '' : 'd-none' }}" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</div>
