# DESIGN.md - SIPETA Pengadilan Agama Gorontalo

## Design Read
Reading this as: Public transparency portal and institutional administration workspace for Pengadilan Agama Gorontalo (SIPETA), in a calm, authoritative Indonesian civic-institutional visual language, dial `ENERGY 1 / RHYTHM 2 / MOTION 1`.

## Brand Identity & Rationale (R-31)
- **Primary Color (`#0F5132` Emerald Institusi):** Merujuk identitas visual peradilan agama dan Mahkamah Agung RI yang tenang dan berwibawa, dengan kontras putih-di-atas-emerald terukur `9.36:1` (WCAG AAA).
- **Dark Primary Hover (`#0B3D26`):** Memberi umpan balik hover/aktif yang jelas (`12.28:1`).
- **Surface & Neutral Text (`#FFFFFF`, `#F8FAFC`, `#1E293B`, `#475569`):** Memaksimalkan keterbacaan tabel keuangan dan daftar dokumen panjang tanpa kelelahan mata (`14.63:1` teks utama, `7.58:1` teks sekunder).
- **Single Deliberate Accent (`#B45309` / `#FEF3C7` + `#78350F`):** Dipakai hemat hanya untuk penanda peringatan/status belum lengkap dan sorotan rating (`8.15:1`).
- **Semantic Status Colors:** Sukses `#0F5132` di `#ECFDF5` (`8.89:1`), Bahaya `#B91C1C` (`6.47:1` teks putih) / `#991B1B` di `#FEF2F2` (`7.60:1`), Info `#0369A1` (`5.93:1` teks putih) / `#075985` di `#F0F9FF` (`7.09:1`).
- **Typography (`Plus Jakarta Sans` + `tabular-nums`):** Keterbacaan tinggi untuk bahasa Indonesia di layar desktop dan ponsel; angka keuangan memakai `font-variant-numeric: tabular-nums` agar kolom rupiah sejajar vertikal.
- **Layout Rhythm (`RHYTHM 2`):** Portal publik memadukan header institusi ringkas, katalog kategori klik-langsung (berbeda dari kotak statis), panel filter dinamis berbasis tahun tersedia, dan tabel dokumen bersih. Panel admin memakai shell navigasi terkelompok dengan satu pola modal CRUD seragam.
- **Motion (`MOTION 1`):** Hanya transisi hover/focus singkat (`150ms`), menghormati `prefers-reduced-motion: reduce`, tanpa animasi loop.
- **Accessibility & Mobile:** Target sentuh minimum `44px`, zoom tidak diblokir, `<html lang="id">`, skip-link, `:focus-visible` kontras tinggi, tombol native `<button>`, label eksplisit `<label for>`, dan tombol Escape untuk semua modal.
