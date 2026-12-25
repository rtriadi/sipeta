# DESIGN.md - SIPETA Pengadilan Agama Gorontalo

## Design Read
Reading this as: Portal transparansi publik dan workspace administrasi lembaga peradilan untuk Pengadilan Agama Gorontalo (SIPETA), dalam gaya **Civic Editorial Emerald & Warm Alabaster** yang modern, berwibawa, dan responsif, dial `ENERGY 2 / RHYTHM 3 / MOTION 2` (referensi lengkap: `design-system/sipeta-pa-gorontalo/MASTER.md`).

## Brand Identity & Rationale (R-31)
- **Primary Color (`#0A3D29` Judicial Deep Emerald):** Identitas visual modern peradilan agama dan Mahkamah Agung RI dengan kontras putih-di-atas-emerald `12.26:1` (WCAG AAA) dan hover `#072D1E` (`14.97:1`).
- **Warm Alabaster Canvas (`#F5F6F2`) & Elevated White Surface (`#FFFFFF`):** Menggantikan abu-abu dingin agar pembacaan laporan anggaran, neraca, dan dokumen panjang lebih nyaman (`15.99:1` teks utama `#141C19`, `7.83:1` teks sekunder `#475550`).
- **Single Deliberate Accent (`#9A5B08` Warm Brass Gold / `#FEF5E4` + `#7C4704`):** Dipakai hemat sebagai garis kehormatan institusi, sorotan rating bintang, dan status perhatian (`5.42:1` tombol, `7.03:1` lencana, `10.00:1` label emas muda `#FDE6B0` di atas hero gelap).
- **Theme Decision (R-21):** Tema terang Warm Alabaster dipilih secara sadar untuk portal dokumen keuangan dan informasi publik lembaga hukum agar keterbacaan tabel angka tetap optimal di berbagai kondisi cahaya.
- **Typography (`Newsreader` + `Plus Jakarta Sans` + `JetBrains Mono`):** `Newsreader` memberi wibawa editorial pada judul utama dan angka KPI; `Plus Jakarta Sans` dengan `tabular-nums` menjaga presisi tabel Rupiah; `JetBrains Mono` dipakai khusus untuk path endpoint API dan prefix API key.
- **Layout Rhythm (`RHYTHM 3`):** Portal publik memakai pola Master-Detail 2 kolom (direktori lengket kiri + workspace dokumen langsung di atas lipatan kanan + pencarian instan di hero). Login memakai split-screen tanpa clutter navbar. Panel admin memakai Sidebar Terkelompok (dapat dilipat ke icon rail di desktop dan berubah menjadi Offcanvas Drawer berlabel "Menu" di ponsel).
- **Motion (`MOTION 2`):** Micro-interaction taktil (`scale(0.97)` saat tekan), hover lift terproteksi `@media (hover: hover)`, shimmer skeleton saat AJAX, transisi panel `220ms`, stagger entrance terkendali (maks 8 item), serta animasi ring progres SVG; seluruhnya GPU-only (`transform`/`opacity`) dan menghormati `prefers-reduced-motion: reduce`.
- **Accessibility & Mobile:** Target sentuh minimum `44px`, zoom tidak diblokir, `<html lang="id">`, skip-link, `:focus-visible` kontras tinggi, tombol native `<button>`, label eksplisit `<label for>`, dan tombol Escape untuk semua modal dan drawer.
