@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
])

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--dk-border) !important;">
    <div>
        @if ($eyebrow)
            <div class="dk-section-label mb-1">{{ $eyebrow }}</div>
        @endif
        <h1 class="dk-page-title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="dk-page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @if (isset($actions) && trim((string) $actions) !== '')
        <div class="d-flex flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
