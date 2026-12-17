@extends('layouts.app')
@section('title', 'DompetKu - Buku Kas Pribadi Harian')
@section('body-class', 'd-flex flex-column min-vh-100')

@section('navbar')
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg dk-navbar" aria-label="Navigasi landing">
            <div class="container" style="max-width: 1180px;">
                <a class="navbar-brand fw-bold d-flex align-items-center text-decoration-none" href="/" style="color: var(--dk-ink);">
                    <span class="dk-logo-frame me-2">
                        <img src="{{ asset('logo.png') }}" alt="DompetKu" width="26" height="26">
                    </span>
                    <span class="dk-display fs-5 fw-semibold">DompetKu</span>
                </a>

                <div class="d-flex align-items-center gap-2 order-lg-3">
                    <button type="button" class="btn btn-outline-secondary dk-icon-btn" data-theme-toggle
                        aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ganti tema">
                        <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary px-3 d-none d-sm-inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-success px-3">Daftar</a>
                    <button class="navbar-toggler dk-icon-btn border" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarLanding" aria-controls="navbarLanding" aria-expanded="false"
                        aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-4" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-lg-2 mt-2 mt-lg-0" id="navbarLanding">
                    <ul class="navbar-nav mx-auto gap-1">
                        <li class="nav-item">
                            <a class="nav-link dk-nav-link" href="#kemampuan">Kemampuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link dk-nav-link" href="#alur">Cara Pakai</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link dk-nav-link" href="#tanya-jawab">Tanya Jawab</a>
                        </li>
                        <li class="nav-item d-sm-none">
                            <a class="nav-link dk-nav-link" href="{{ route('login') }}">Masuk ke Akun</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
@endsection

@section('content')
    {{-- Asymmetric Hero + Live Interactive Cashflow Simulator --}}
    <section class="py-5">
        <div class="container py-lg-3" style="max-width: 1180px;">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <div class="d-inline-flex align-items-center gap-2 mb-3">
                        <span class="dk-section-label">Buku Kas Pribadi</span>
                    </div>
                    <h1 class="dk-display fw-semibold mb-3" style="font-size: clamp(2.25rem, 4.2vw, 3.35rem); line-height: 1.08;">
                        Catat setiap rupiah dalam buku kas yang tenang.
                    </h1>
                    <p class="text-muted fs-5 mb-4">
                        Pemasukan, pengeluaran, pembacaan struk belanja, hingga target tabungan tersusun rapi tanpa tampilan yang melelahkan mata.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg px-4">
                            Buat Akun DompetKu
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">
                            Masuk ke Buku Kas
                        </a>
                    </div>
                    <p class="small text-muted mb-0">
                        Coba langsung alur pencatatan melalui simulasi interaktif di sebelah kanan sebelum mendaftar.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="dk-sim-widget" aria-label="Simulasi interaktif buku kas">
                        <div class="dk-sim-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="small d-block opacity-75">Simulasi Interaktif (Contoh)</span>
                                    <div class="dk-display dk-num fw-semibold" id="simSaldo" style="font-size: clamp(1.7rem, 3vw, 2.25rem); line-height: 1.15;">
                                        Rp 0
                                    </div>
                                </div>
                                <button type="button" id="simResetBtn" class="btn btn-sm btn-outline-light px-3" style="min-height: 36px;">
                                    Reset Simulasi
                                </button>
                            </div>

                            <div class="dk-ratio-track mb-2" aria-hidden="true">
                                <div class="dk-ratio-income" id="simIncomeBar" style="width: 50%;"></div>
                                <div class="dk-ratio-expense" id="simExpenseBar" style="width: 50%;"></div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between small dk-num">
                                <span>Pemasukan: <strong id="simPemasukan">Rp 0</strong></span>
                                <span>Pengeluaran: <strong id="simPengeluaran">Rp 0</strong></span>
                            </div>
                        </div>

                        <div class="p-3 p-sm-4">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" class="btn btn-outline-success btn-sm" data-sim-preset="Gaji Bulanan|pemasukan|3500000">
                                    + Gaji Rp 3,5 jt
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-sim-preset="Makan Siang|pengeluaran|45000">
                                    - Makan Rp 45 rb
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-sim-preset="Transportasi|pengeluaran|25000">
                                    - Transport Rp 25 rb
                                </button>
                            </div>

                            <form id="simForm" class="row g-2 mb-3">
                                <div class="col-sm-5">
                                    <label for="simJudul" class="visually-hidden">Judul transaksi contoh</label>
                                    <input type="text" id="simJudul" class="form-control form-control-sm" placeholder="Contoh: Beli Kopi" maxlength="40" required>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <label for="simTipe" class="visually-hidden">Tipe transaksi contoh</label>
                                    <select id="simTipe" class="form-select form-select-sm">
                                        <option value="pengeluaran">Keluar</option>
                                        <option value="pemasukan">Masuk</option>
                                    </select>
                                </div>
                                <div class="col-6 col-sm-2">
                                    <label for="simNominal" class="visually-hidden">Nominal contoh</label>
                                    <input type="number" id="simNominal" class="form-control form-control-sm dk-num" placeholder="Nominal" min="1" required>
                                </div>
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-success btn-sm w-100">Catat</button>
                                </div>
                            </form>

                            <div class="dk-sheet" id="simList" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4-Pillar Architectural Strip (Zero Boxy Cards) --}}
    <section aria-label="Ringkasan pilar produk">
        <div class="dk-pillar-strip">
            <div class="dk-pillar-cell">
                <span class="dk-section-label d-block mb-2">01 / Scan Struk</span>
                <h2 class="h6 fw-bold mb-1">Baca struk belanja otomatis</h2>
                <p class="text-muted small mb-0">Unggah foto struk hingga 5MB untuk mengisi judul, tipe, nominal, dan keterangan.</p>
            </div>
            <div class="dk-pillar-cell">
                <span class="dk-section-label d-block mb-2">02 / Pos Kategori</span>
                <h2 class="h6 fw-bold mb-1">Saldo per sumber pemasukan</h2>
                <p class="text-muted small mb-0">Pisahkan pemasukan dan pengeluaran dengan ikon yang mudah dikenali sekilas.</p>
            </div>
            <div class="dk-pillar-cell">
                <span class="dk-section-label d-block mb-2">03 / Arsip &amp; Ekspor</span>
                <h2 class="h6 fw-bold mb-1">Filter &amp; unduh laporan bulanan</h2>
                <p class="text-muted small mb-0">Saring berdasarkan kata kunci, tipe, atau tanggal lalu ekspor ke spreadsheet.</p>
            </div>
            <div class="dk-pillar-cell">
                <span class="dk-section-label d-block mb-2">04 / Target</span>
                <h2 class="h6 fw-bold mb-1">Tabungan terukur bertahap</h2>
                <p class="text-muted small mb-0">Tetapkan sasaran nominal, tenggat waktu, dan setor langsung dari ringkasan.</p>
            </div>
        </div>
    </section>

    {{-- Interactive Capability Dossier --}}
    <section id="kemampuan" class="py-5">
        <div class="container py-lg-3" style="max-width: 1180px;">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <p class="dk-section-label mb-1">Kemampuan Inti</p>
                    <h2 class="dk-display h1 fw-semibold mb-0">Setiap bagian dirancang untuk kebiasaan harian</h2>
                </div>
                <p class="text-muted small mb-0" style="max-width: 26rem;">
                    Pilih modul di bawah untuk meninjau alur kerja nyata di dalam DompetKu.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 d-flex flex-column gap-2" role="tablist" aria-label="Modul utama DompetKu">
                    <button type="button" class="dk-dossier-tab is-active" role="tab" id="tab-transaksi"
                        aria-selected="true" aria-controls="panel-transaksi" data-dossier-tab="transaksi">
                        <div>
                            <div class="fw-bold">Transaksi &amp; Scan Struk AI</div>
                            <small class="text-muted">Input manual cepat atau unggah foto struk</small>
                        </div>
                        <i class="bi bi-receipt fs-5 text-success flex-shrink-0" aria-hidden="true"></i>
                    </button>

                    <button type="button" class="dk-dossier-tab" role="tab" id="tab-kategori"
                        aria-selected="false" aria-controls="panel-kategori" data-dossier-tab="kategori">
                        <div>
                            <div class="fw-bold">Pos Kategori &amp; Saldo</div>
                            <small class="text-muted">Pisahkan sumber pemasukan dan pengeluaran</small>
                        </div>
                        <i class="bi bi-journal-bookmark fs-5 text-success flex-shrink-0" aria-hidden="true"></i>
                    </button>

                    <button type="button" class="dk-dossier-tab" role="tab" id="tab-riwayat"
                        aria-selected="false" aria-controls="panel-riwayat" data-dossier-tab="riwayat">
                        <div>
                            <div class="fw-bold">Riwayat Filter &amp; Ekspor</div>
                            <small class="text-muted">Telusuri catatan dan unduh rekap bulanan</small>
                        </div>
                        <i class="bi bi-file-earmark-spreadsheet fs-5 text-success flex-shrink-0" aria-hidden="true"></i>
                    </button>

                    <button type="button" class="dk-dossier-tab" role="tab" id="tab-target"
                        aria-selected="false" aria-controls="panel-target" data-dossier-tab="target">
                        <div>
                            <div class="fw-bold">Target Tabungan Bertahap</div>
                            <small class="text-muted">Catat setoran kecil langsung dari ringkasan</small>
                        </div>
                        <i class="bi bi-bullseye fs-5 text-success flex-shrink-0" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="col-lg-7">
                    <div id="panel-transaksi" class="dk-dossier-panel h-100 d-flex flex-column justify-content-between"
                        role="tabpanel" aria-labelledby="tab-transaksi" data-dossier-panel="transaksi">
                        <div>
                            <span class="dk-badge-income mb-3">Pencatatan Harian</span>
                            <h3 class="dk-display h2 fw-semibold mb-3">Foto struk belanja, periksa hasilnya, lalu simpan.</h3>
                            <p class="text-muted mb-4">
                                Saat berbelanja, pilih foto struk (JPG, PNG, WEBP, AVIF, atau HEIC hingga 5MB). Sistem membaca tipe transaksi, nominal, serta keterangan lalu mengisi formulir agar Anda bisa mengecek kembali sebelum menyimpan.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Kontrol penuh sebelum simpan</div>
                                        <p class="text-muted small mb-0">Judul, kategori, tanggal, dan nominal tetap dapat Anda koreksi kapan saja.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Grafik pengeluaran per kategori</div>
                                        <p class="text-muted small mb-0">Ringkasan proporsi pengeluaran langsung diperbarui di dashboard.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--dk-border) !important;">
                            <span class="small text-muted">Tersedia setelah login di menu Transaksi</span>
                            <a href="{{ route('register') }}" class="fw-semibold small text-decoration-none" style="color: var(--dk-brand-text);">
                                Mulai catat <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div id="panel-kategori" class="dk-dossier-panel h-100 d-none flex-column justify-content-between"
                        role="tabpanel" aria-labelledby="tab-kategori" data-dossier-panel="kategori">
                        <div>
                            <span class="dk-badge-income mb-3">Struktur Pos</span>
                            <h3 class="dk-display h2 fw-semibold mb-3">Setiap pemasukan dan pengeluaran punya rumahnya sendiri.</h3>
                            <p class="text-muted mb-4">
                                Pengguna baru langsung menerima daftar kategori bawaan saat mendaftar. Anda bebas menambah, mengganti ikon, dan memisahkan kategori pemasukan yang melacak saldo maupun kategori pengeluaran harian.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Pilihan ikon yang jelas</div>
                                        <p class="text-muted small mb-0">Bedakan kebutuhan makan, transport, tagihan, hingga gaji secara visual.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Saldo per pos pemasukan</div>
                                        <p class="text-muted small mb-0">Pantau sisa dana pada tiap kategori pemasukan langsung dari daftar kategori.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--dk-border) !important;">
                            <span class="small text-muted">Dikelola di menu Kategori</span>
                            <a href="{{ route('register') }}" class="fw-semibold small text-decoration-none" style="color: var(--dk-brand-text);">
                                Atur kategori <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div id="panel-riwayat" class="dk-dossier-panel h-100 d-none flex-column justify-content-between"
                        role="tabpanel" aria-labelledby="tab-riwayat" data-dossier-panel="riwayat">
                        <div>
                            <span class="dk-badge-income mb-3">Arsip &amp; Rekap</span>
                            <h3 class="dk-display h2 fw-semibold mb-3">Temukan catatan lama dalam hitungan detik.</h3>
                            <p class="text-muted mb-4">
                                Gunakan filter gabungan berdasarkan kata kunci judul, tipe pemasukan atau pengeluaran, dan rentang tanggal. Saat perlu laporan bulanan, pilih bulan dan tahun untuk mengunduh rekap spreadsheet.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Detail transaksi utuh</div>
                                        <p class="text-muted small mb-0">Buka halaman detail untuk melihat catatan tambahan serta riwayat nominalnya.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Ekspor per bulan</div>
                                        <p class="text-muted small mb-0">Unduh arsip transaksi bulanan untuk disimpan atau diolah lebih lanjut.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--dk-border) !important;">
                            <span class="small text-muted">Tersedia di menu Riwayat</span>
                            <a href="{{ route('register') }}" class="fw-semibold small text-decoration-none" style="color: var(--dk-brand-text);">
                                Buka buku kas <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div id="panel-target" class="dk-dossier-panel h-100 d-none flex-column justify-content-between"
                        role="tabpanel" aria-labelledby="tab-target" data-dossier-panel="target">
                        <div>
                            <span class="dk-badge-accent mb-3">Perencanaan Dana</span>
                            <h3 class="dk-display h2 fw-semibold mb-3">Pisahkan dana tujuan agar tidak tercampur belanja harian.</h3>
                            <p class="text-muted mb-4">
                                Tentukan nama target, ikon, nominal sasaran, jumlah awal, serta deadline bila diperlukan. Setoran tambahan bisa langsung dimasukkan dari halaman Dashboard maupun halaman Target Tabungan.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Progres persentase otomatis</div>
                                        <p class="text-muted small mb-0">Lihat jarak menuju target secara langsung lewat bar progres dan nominal terkumpul.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="dk-surface-muted p-3 h-100">
                                        <div class="fw-semibold small mb-1">Setor cepat dari dashboard</div>
                                        <p class="text-muted small mb-0">Tidak perlu berpindah halaman hanya untuk menambah tabungan harian.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--dk-border) !important;">
                            <span class="small text-muted">Tersedia di Dashboard &amp; Target</span>
                            <a href="{{ route('register') }}" class="fw-semibold small text-decoration-none" style="color: var(--dk-brand-text);">
                                Buat target <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Luxury Editorial Band: Alur Pemakaian --}}
    <section id="alur" class="dk-luxury-band py-5">
        <div class="container py-lg-4" style="max-width: 1180px;">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-4">
                    <p class="dk-section-label mb-2">Cara Pakai</p>
                    <h2 class="dk-display h1 fw-semibold mb-3">Tiga langkah ringkas tanpa kurva belajar yang rumit.</h2>
                    <p class="dk-band-muted mb-0">
                        Alur pencatatan dirancang supaya Anda cukup membuka DompetKu sebentar setiap selesai bertransaksi.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="dk-luxury-row d-flex flex-column flex-sm-row gap-3 gap-sm-4 align-items-start">
                        <div class="dk-step-num flex-shrink-0" style="min-width: 3rem;">01</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Daftar akun &amp; terima kategori bawaan</h3>
                            <p class="dk-band-muted mb-0">
                                Saat membuat akun dengan nama dan email, sistem otomatis menyiapkan kategori awal agar Anda bisa langsung mencatat tanpa pengaturan bertele-tele.
                            </p>
                        </div>
                    </div>
                    <div class="dk-luxury-row d-flex flex-column flex-sm-row gap-3 gap-sm-4 align-items-start">
                        <div class="dk-step-num flex-shrink-0" style="min-width: 3rem;">02</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Catat transaksi manual atau unggah struk</h3>
                            <p class="dk-band-muted mb-0">
                                Masukkan pemasukan dan pengeluaran sesuai kategori, atau unggah foto struk belanja untuk mengisi kolom formulir secara otomatis.
                            </p>
                        </div>
                    </div>
                    <div class="dk-luxury-row d-flex flex-column flex-sm-row gap-3 gap-sm-4 align-items-start">
                        <div class="dk-step-num flex-shrink-0" style="min-width: 3rem;">03</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Pantau saldo, grafik, dan target tabungan</h3>
                            <p class="dk-band-muted mb-0">
                                Periksa posisi saldo bersih, sebaran kategori pengeluaran, dan progres tabungan, lalu ekspor rekap bulanan kapan pun dibutuhkan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Split Concierge FAQ --}}
    <section id="tanya-jawab" class="py-5">
        <div class="container py-lg-3" style="max-width: 1180px;">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="dk-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <p class="dk-section-label mb-2">Tanya Jawab &amp; Privasi</p>
                            <h2 class="dk-display h2 fw-semibold mb-3">Pertanyaan yang sering diajukan</h2>
                            <p class="text-muted mb-4">
                                Semua catatan keuangan hanya tampil pada akun pemiliknya. Fitur pembacaan struk tidak menyimpan gambar struk maupun isi catatan ke log sistem.
                            </p>
                        </div>
                        <div class="pt-3 border-top d-flex flex-wrap gap-2" style="border-color: var(--dk-border) !important;">
                            <a href="{{ route('register') }}" class="btn btn-success">Daftar Sekarang</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary">Masuk</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="accordion accordion-flush border-top border-bottom" id="faqAccordion" style="border-color: var(--dk-border) !important;">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold px-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                    Apa saja yang bisa dicatat di DompetKu?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-0 pt-0">
                                    Anda dapat mencatat pemasukan dan pengeluaran harian lengkap dengan kategori, tanggal, serta keterangan, sekaligus mengelola target tabungan dan melihat riwayat transaksi.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold px-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Bagaimana privasi foto struk dan transaksi saya?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-0 pt-0">
                                    Setiap catatan transaksi hanya dapat dibuka oleh akun Anda setelah login. Untuk fitur Scan Struk, sistem hanya mencatat metadata teknis pemanggilan tanpa menyimpan gambar struk atau teks hasil pembacaan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold px-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Format gambar apa yang didukung oleh Scan Struk?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-0 pt-0">
                                    Anda dapat mengunggah gambar JPG, JPEG, PNG, WEBP, AVIF, atau HEIC dengan ukuran maksimal 5MB di halaman Tambah Transaksi.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold px-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    Apakah riwayat transaksi bisa diekspor ke spreadsheet?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body px-0 pt-0">
                                    Bisa. Di halaman Riwayat Transaksi tersedia pemilih bulan dan tahun untuk mengunduh rekap transaksi bulanan secara langsung.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Closing Editorial Card --}}
    <section class="pb-5 pt-2">
        <div class="container" style="max-width: 1180px;">
            <div class="dk-closing-card p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="dk-section-label mb-2">Mulai Hari Ini</p>
                        <h2 class="dk-display h1 fw-semibold mb-2">Siap merapikan catatan keuangan pribadi Anda?</h2>
                        <p class="text-muted mb-0">
                            Buat akun dalam hitungan detik, sesuaikan kategori, dan mulai pantau arus kas dari satu dashboard.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg px-4">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('includes.footer')
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Interactive Dossier Tabs
            const tabs = Array.from(document.querySelectorAll('[data-dossier-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-dossier-panel]'));
            if (tabs.length && panels.length) {
                const activateTab = (key) => {
                    tabs.forEach((tab) => {
                        const active = tab.getAttribute('data-dossier-tab') === key;
                        tab.classList.toggle('is-active', active);
                        tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    panels.forEach((panel) => {
                        const active = panel.getAttribute('data-dossier-panel') === key;
                        panel.classList.toggle('d-none', !active);
                        panel.classList.toggle('d-flex', active);
                    });
                };

                tabs.forEach((tab, idx) => {
                    tab.addEventListener('click', () => activateTab(tab.getAttribute('data-dossier-tab')));
                    tab.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                            e.preventDefault();
                            const next = tabs[(idx + 1) % tabs.length];
                            next.focus();
                            activateTab(next.getAttribute('data-dossier-tab'));
                        } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                            e.preventDefault();
                            const prev = tabs[(idx - 1 + tabs.length) % tabs.length];
                            prev.focus();
                            activateTab(prev.getAttribute('data-dossier-tab'));
                        }
                    });
                });
            }

            // Live Interactive Cashflow Simulator
            const simList = document.getElementById('simList');
            const simSaldo = document.getElementById('simSaldo');
            const simPemasukan = document.getElementById('simPemasukan');
            const simPengeluaran = document.getElementById('simPengeluaran');
            const simIncomeBar = document.getElementById('simIncomeBar');
            const simExpenseBar = document.getElementById('simExpenseBar');
            const simForm = document.getElementById('simForm');
            const simJudul = document.getElementById('simJudul');
            const simTipe = document.getElementById('simTipe');
            const simNominal = document.getElementById('simNominal');
            const simResetBtn = document.getElementById('simResetBtn');

            if (!simList) return;

            const fmt = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
            const initialItems = [
                { judul: 'Gaji Bulanan (Contoh)', tipe: 'pemasukan', nominal: 5000000 },
                { judul: 'Belanja Harian (Contoh)', tipe: 'pengeluaran', nominal: 185000 },
            ];
            let items = initialItems.map((i) => ({ ...i }));

            const renderSim = () => {
                let inc = 0;
                let exp = 0;
                items.forEach((it) => {
                    if (it.tipe === 'pemasukan') inc += it.nominal;
                    else exp += it.nominal;
                });
                const saldo = inc - exp;
                const total = inc + exp;
                const incPct = total > 0 ? Math.round((inc / total) * 100) : 50;
                const expPct = total > 0 ? 100 - incPct : 50;

                simSaldo.textContent = fmt(saldo);
                simPemasukan.textContent = fmt(inc);
                simPengeluaran.textContent = fmt(exp);
                simIncomeBar.style.width = incPct + '%';
                simExpenseBar.style.width = expPct + '%';

                simList.innerHTML = '';
                if (!items.length) {
                    const empty = document.createElement('div');
                    empty.className = 'p-4 text-center text-muted small';
                    empty.textContent = 'Simulasi kosong. Tambahkan pemasukan atau pengeluaran contoh di atas.';
                    simList.appendChild(empty);
                    return;
                }

                items.forEach((it, idx) => {
                    const row = document.createElement('div');
                    row.className = 'dk-sheet-row d-flex align-items-center justify-content-between gap-2';
                    const isInc = it.tipe === 'pemasukan';

                    const left = document.createElement('div');
                    left.className = 'd-flex align-items-center gap-2 min-w-0';

                    const tile = document.createElement('span');
                    tile.className = 'dk-icon-tile ' + (isInc ? 'dk-icon-tile-income' : 'dk-icon-tile-expense');
                    tile.style.width = '36px';
                    tile.style.height = '36px';
                    tile.innerHTML = '<i class="bi ' + (isInc ? 'bi-arrow-down-left' : 'bi-arrow-up-right') + '" aria-hidden="true"></i>';

                    const title = document.createElement('span');
                    title.className = 'fw-semibold small text-truncate';
                    title.textContent = it.judul;

                    left.appendChild(tile);
                    left.appendChild(title);

                    const right = document.createElement('div');
                    right.className = 'd-flex align-items-center gap-2 flex-shrink-0';

                    const amount = document.createElement('span');
                    amount.className = 'dk-num fw-bold small ' + (isInc ? 'text-success' : 'text-danger');
                    amount.textContent = (isInc ? '+' : '-') + fmt(it.nominal);

                    const del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'btn btn-outline-secondary dk-icon-btn';
                    del.style.minWidth = '36px';
                    del.style.minHeight = '36px';
                    del.setAttribute('aria-label', 'Hapus baris simulasi ' + it.judul);
                    del.innerHTML = '<i class="bi bi-x-lg small" aria-hidden="true"></i>';
                    del.addEventListener('click', () => {
                        items.splice(idx, 1);
                        renderSim();
                    });

                    right.appendChild(amount);
                    right.appendChild(del);
                    row.appendChild(left);
                    row.appendChild(right);
                    simList.appendChild(row);
                });
            };

            document.querySelectorAll('[data-sim-preset]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const [judul, tipe, raw] = btn.getAttribute('data-sim-preset').split('|');
                    const nominal = parseInt(raw, 10);
                    if (judul && !Number.isNaN(nominal)) {
                        items.unshift({ judul, tipe, nominal });
                        if (items.length > 6) items.pop();
                        renderSim();
                    }
                });
            });

            if (simForm) {
                simForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const judul = simJudul.value.trim();
                    const tipe = simTipe.value;
                    const nominal = parseInt(simNominal.value, 10);
                    if (!judul || Number.isNaN(nominal) || nominal <= 0) return;
                    items.unshift({ judul, tipe, nominal });
                    if (items.length > 6) items.pop();
                    simJudul.value = '';
                    simNominal.value = '';
                    renderSim();
                });
            }

            if (simResetBtn) {
                simResetBtn.addEventListener('click', () => {
                    items = initialItems.map((i) => ({ ...i }));
                    renderSim();
                });
            }

            renderSim();
        });
    </script>
@endsection
