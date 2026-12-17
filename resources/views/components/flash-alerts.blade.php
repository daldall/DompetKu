@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3" role="alert">
        <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
        <small class="flex-grow-1">{{ session('success') }}</small>
        <button type="button" class="btn-close btn-close-sm position-static" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3" role="alert">
        <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
        <small class="flex-grow-1">{{ session('error') }}</small>
        <button type="button" class="btn-close btn-close-sm position-static" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
        <small class="flex-grow-1">{{ session('warning') }}</small>
        <button type="button" class="btn-close btn-close-sm position-static" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-sm position-static" data-bs-dismiss="alert" aria-label="Tutup pesan error"></button>
        </div>
    </div>
@endif
