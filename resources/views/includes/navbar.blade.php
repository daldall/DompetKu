<aside class="dk-sidebar" aria-label="Navigasi ruang kerja">
    {{-- Mobile & Desktop Brand Header --}}
    <div class="d-flex align-items-center justify-content-between p-3 px-lg-4 border-bottom" style="border-color: var(--dk-border) !important;">
        <a class="d-flex align-items-center text-decoration-none gap-2" href="{{ route('dashboard') }}" style="color: var(--dk-ink);">
            <span class="dk-logo-frame">
                <img src="{{ asset('logo.png') }}" alt="DompetKu" width="26" height="26">
            </span>
            <span class="dk-display fs-5 fw-semibold">DompetKu</span>
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button type="button" class="btn btn-outline-secondary dk-icon-btn" data-theme-toggle
                aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ganti tema">
                <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <button class="btn btn-outline-secondary dk-icon-btn" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarNavUser" aria-controls="sidebarNavUser" aria-expanded="false"
                aria-label="Buka menu navigasi">
                <i class="bi bi-list fs-4" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    {{-- Collapsible Navigation Body --}}
    <div class="collapse d-lg-flex flex-column flex-grow-1 p-3 justify-content-between" id="sidebarNavUser">
        <div>
            <div class="mb-3">
                <a href="{{ route('transaksi.create') }}" class="btn btn-success w-100 justify-content-center">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Catat Transaksi</span>
                </a>
            </div>

            <nav aria-label="Menu utama" class="d-flex flex-column gap-1">
                @if (Auth::user()?->isAdmin())
                    <a class="dk-sidebar-link {{ request()->is('admin*') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}" @if(request()->is('admin*')) aria-current="page" @endif>
                        <i class="bi bi-shield-lock" aria-hidden="true"></i>
                        <span>Konsol Admin</span>
                    </a>
                @endif
                <a class="dk-sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}" @if(request()->is('dashboard')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                    <span>Ringkasan</span>
                </a>
                <a class="dk-sidebar-link {{ request()->is('transaksi*') ? 'active' : '' }}"
                    href="{{ route('transaksi.index') }}" @if(request()->is('transaksi*')) aria-current="page" @endif>
                    <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                    <span>Transaksi</span>
                </a>
                <a class="dk-sidebar-link {{ request()->is('kategori*') ? 'active' : '' }}"
                    href="{{ route('kategori.index') }}" @if(request()->is('kategori*')) aria-current="page" @endif>
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                    <span>Kategori</span>
                </a>
                <a class="dk-sidebar-link {{ request()->is('riwayat*') ? 'active' : '' }}"
                    href="{{ route('riwayat.index') }}" @if(request()->is('riwayat*')) aria-current="page" @endif>
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    <span>Riwayat</span>
                </a>
                <a class="dk-sidebar-link {{ request()->is('target*') ? 'active' : '' }}"
                    href="{{ route('target.index') }}" @if(request()->is('target*')) aria-current="page" @endif>
                    <i class="bi bi-bullseye" aria-hidden="true"></i>
                    <span>Target Tabungan</span>
                </a>
            </nav>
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

            <a href="{{ route('profile') }}" class="dk-sidebar-link {{ request()->is('profile*') ? 'active' : '' }}"
                @if(request()->is('profile*')) aria-current="page" @endif>
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 28px; height: 28px; background-color: var(--dk-brand-soft); color: var(--dk-brand-text);">
                    <i class="bi bi-person-fill small" aria-hidden="true"></i>
                </span>
                <span class="text-truncate">{{ Auth::user()->nama ?? 'Profil' }}</span>
            </a>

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
