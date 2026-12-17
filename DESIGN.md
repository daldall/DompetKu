# DESIGN.md — DompetKu

## Design Read
Reading this as: Personal finance ledger web app & admin console for Indonesian individuals, in a warm luxury editorial ledger ("buku kas pribadi") style, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

## Dials
Dial: ENERGY 2 / RHYTHM 2 / MOTION 1

- **ENERGY 2 (Balanced):** Tenang, dewasa, dan berkelas. Kedalaman permukaan diperoleh dari elevasi halus dan garis tepi presisi, tanpa dekorasi neon atau ikon melayang.
- **RHYTHM 2 (Consistent with breaks):** Halaman landing memvariasikan komposisi antar section (asymmetric split hero, feature showcase, horizontal step strip, two-column FAQ, focused CTA). Halaman aplikasi menempatkan Saldo Bersih sebagai fokus utama di atas kartu pemasukan/pengeluaran dan daftar buku kas.
- **MOTION 1 (Hover & focus only):** Transisi mikro `150ms ease` pada hover, fokus, dan progress bar. Nonaktif otomatis pada `prefers-reduced-motion: reduce`.

## Palette (3 Core + 1 Accent)
- **Light Mode (Warm Alabaster):** `#F6F4EE` (canvas), `#FFFFFF` (kartu), `#EFECE3` (permukaan sekunder), `#E2DDD1` (garis batas), `#141E1A` (teks utama), `#4C5B54` (teks sekunder).
- **Dark Mode (Obsidian Ledger):** `#0C100E` (canvas dengan cahaya ambient tipis di atas), `#131A17` (kartu), `#18211D` (elevated popover), `#1B2521` (permukaan sekunder), `#25312C` (garis batas), `#F3F0E8` (teks utama), `#A6B4AD` (teks sekunder).
- **Core 1 — Deep Emerald:** `#114B37` (light fill), `#1B6B4F` (dark fill), `#6AD2AA` (luminous emerald text di dark mode).
- **Core 2 — Terracotta Red:** `#B42318` (pengeluaran & hapus), `#F7978E` (teks pengeluaran di dark mode).
- **Accent — Champagne Gold:** `#B08132` (light) / `#D4AF6A` (dark) untuk penanda section editorial, angka langkah, dan detail hairline kartu fokus.

## Typography
- **Display / Headings:** `Newsreader` (serif editorial hangat dan berwibawa).
- **UI & Body:** `Plus Jakarta Sans` (bersih, mudah dipindai di tabel dan perangkat kecil).
- **Numbers:** `font-variant-numeric: tabular-nums` pada seluruh nominal Rupiah dan metrik agar kolom angka sejajar.
