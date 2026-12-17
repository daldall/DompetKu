<aside class="dk-sidebar" aria-label="Navigasi konsol admin">
    <div class="d-flex align-items-center justify-content-between p-3 px-lg-4 border-bottom" style="border-color: var(--dk-border) !important;">
        <a class="d-flex align-items-center text-decoration-none gap-2" href="{{ route('admin.dashboard') }}" style="color: var(--dk-ink);">
            <span class="dk-logo-frame">
                <img src="{{ asset('logo.png') }}" alt="DompetKu" width="26" height="26">
            </span>
            <span class="dk-display fs-5 fw-semibold">DompetKu</span>
            <span class="dk-badge-accent">Admin</span>
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button type="button" class="btn btn-outline-secondary dk-icon-btn" data-theme-toggle
                aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ganti tema">
                <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <button class="btn btn-outline-secondary dk-icon-btn" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarNavAdmin" aria-controls="sidebarNavAdmin" aria-expanded="false"
                aria-label="Buka menu navigasi admin">
                <i class="bi bi-list fs-4" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="collapse d-lg-flex flex-column flex-grow-1 p-3 justify-content-between" id="sidebarNavAdmin">
        <div>
            <nav aria-label="Menu admin" class="d-flex flex-column gap-1">
                <a class="dk-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Ringkasan Sistem</span>
                </a>
                <a class="dk-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Manajemen User</span>
                </a>
                <a class="dk-sidebar-link {{ request()->routeIs('admin.ai-usage.*') ? 'active' : '' }}"
                    href="{{ route('admin.ai-usage.index') }}" @if(request()->routeIs('admin.ai-usage.*')) aria-current="page" @endif>
                    <i class="bi bi-cpu" aria-hidden="true"></i>
                    <span>AI Usage</span>
                </a>
                <a class="dk-sidebar-link {{ request()->routeIs('admin.default-kategori.*') ? 'active' : '' }}"
                    href="{{ route('admin.default-kategori.index') }}" @if(request()->routeIs('admin.default-kategori.*')) aria-current="page" @endif>
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <span>Kategori Default</span>
                </a>
            </nav>

            <hr class="my-3" style="border-color: var(--dk-border);">

            <a class="dk-sidebar-link" href="{{ route('dashboard') }}">
                <i class="bi bi-arrow-left-circle" aria-hidden="true"></i>
                <span>Kembali ke Aplikasi</span>
            </a>
        </div>

        <div class="pt-3 mt-3 border-top d-flex flex-column gap-2" style="border-color: var(--dk-border) !important;">
            <div class="d-none d-lg-flex align-items-center justify-content-between px-2 py-1">
                <span class="small text-muted fw-semibold">Tema Tampilan</span>
                <button type="button" class="btn btn-outline-secondary btn-sm px-2" data-theme-toggle
                    aria-label="Ganti ke mode gelap" aria-pressed="false">
                    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                    <span data-theme-label>Gelap</span>
                </button>
            </div>

            <div class="px-2 py-1 small text-muted text-truncate">
                Masuk sebagai <strong style="color: var(--dk-ink);">{{ Auth::user()->nama ?? 'Admin' }}</strong>
            </div>

            <form action="{{ route('logout') }}" method="POST" data-loading-form>
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 justify-content-start px-3" data-loading-text="Keluar...">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
