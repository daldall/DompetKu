@props([
    'name' => 'ikon',
    'selected' => 'bi-tag-fill',
    'icons' => [],
])

<div>
    <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="{{ $selected }}" required>
    <div class="d-flex flex-wrap gap-2" data-icon-picker="{{ $name }}" role="group" aria-label="Pilih ikon">
        @foreach ($icons as $icon)
            @php $isSelected = $selected === $icon; @endphp
            <button type="button"
                class="dk-picker-icon ikon-pilih {{ $isSelected ? 'is-selected' : '' }}"
                data-ikon="{{ $icon }}"
                aria-label="Ikon {{ str_replace(['bi-', '-fill'], '', $icon) }}"
                aria-pressed="{{ $isSelected ? 'true' : 'false' }}">
                <i class="bi {{ $icon }} fs-5" aria-hidden="true"></i>
            </button>
        @endforeach
    </div>
</div>
