# Design System Master: SIPETA Pengadilan Agama Gorontalo

Generated and synthesized via `ui-ux-pro-max`, `emil-design-eng`, and `antislop` (Mode: DURING).

## Design Dials & Read
- **Design Read**: Portal transparansi publik dan workspace administrasi lembaga peradilan (SIPETA Pengadilan Agama Gorontalo), dalam gaya **Civic Editorial Emerald & Warm Alabaster** yang berwibawa, modern, dan responsif.
- **Antislop Dials**: `ENERGY 2 / RHYTHM 3 / MOTION 2`
- **UI/UX Pro Max Dials**: `Variance 7/10` | `Motion 6/10` | `Density 5/10 (Public) / 7/10 (Admin)`
- **Theme Policy (R-21)**: Fixed **Warm Alabaster Light Theme** chosen deliberately for long-form financial tables, official court documents, and public civic readability across mobile and desktop screens.

## Verified Color Tokens (WCAG 2.2 AA/AAA)
| Role | Token | Hex | Contrast Proof |
| :--- | :--- | :--- | :--- |
| Primary / Hero | `--sipeta-primary` | `#0A3D29` | `#FFFFFF` on `#0A3D29` = `12.26:1` (AAA) |
| Primary Hover | `--sipeta-primary-hover` | `#072D1E` | `#FFFFFF` on `#072D1E` = `14.97:1` (AAA) |
| Active Emerald | `--sipeta-primary-active` | `#0F6E4A` | `#FFFFFF` on `#0F6E4A` = `6.27:1` (AA) |
| Primary Soft | `--sipeta-primary-soft` | `#E8F5EE` | `#0A3D29` on `#E8F5EE` = `10.94:1` (AAA) |
| Hero Subtitle | `--sipeta-hero-muted` | `#E6F4EC` | `#E6F4EC` on `#0A3D29` = `10.81:1` (AAA) |
| Hero Gold Label | `--sipeta-gold-on-dark` | `#FDE6B0` | `#FDE6B0` on `#0A3D29` = `10.00:1` (AAA) |
| Canvas | `--sipeta-bg` | `#F5F6F2` | `#141C19` on `#F5F6F2` = `15.99:1` (AAA) |
| Surface | `--sipeta-surface` | `#FFFFFF` | `#141C19` on `#FFFFFF` = `17.36:1` (AAA) |
| Secondary Text | `--sipeta-muted` | `#475550` | `#475550` on `#FFFFFF` = `7.83:1` (AAA) |
| Accent (Brass Gold) | `--sipeta-accent` | `#9A5B08` | `#FFFFFF` on `#9A5B08` = `5.42:1` (AA) |
| Accent Soft | `--sipeta-accent-soft` | `#FEF5E4` | `#7C4704` on `#FEF5E4` = `7.03:1` (AAA) |
| Danger | `--sipeta-danger` | `#B42318` | `#FFFFFF` on `#B42318` = `6.57:1` (AA) |
| Info | `--sipeta-info` | `#0B5CAD` | `#FFFFFF` on `#0B5CAD` = `6.67:1` (AA) |

## Typography Stack
- **Display / Editorial Headings**: `'Newsreader', Georgia, serif` (fluid scale via `clamp()`, optical sizing for judicial dignity)
- **UI / Tables / Forms**: `'Plus Jakarta Sans', system-ui, sans-serif` (`tabular-nums` for currency & counts)
- **Technical / API Paths / Keys**: `'JetBrains Mono', ui-monospace, monospace`

## Layout Architecture
- **Public Portal (`/`)**: Editorial Hero with Instant Search + Live Metrics -> Segmented Mode Switch -> 2-Column Asymmetric Master-Detail Workbench (Sticky Directory Rail `4/12` + Active Document Workspace `8/12` above the fold).
- **Login (`/auth`)**: Dedicated Split-Screen Institutional Showcase without public navbar clutter.
- **Admin & Monitoring Workspace**: Collapsible Grouped Sidebar (`268px` desktop, icon rail `76px`, Offcanvas Drawer with labeled "Menu" trigger on mobile) + Compact Sticky Topbar (`64px`).

## Motion Grammar (GPU-Only, CSP-Safe, Reduced-Motion Ready)
- Easing: `--ease-out: cubic-bezier(0.23, 1, 0.32, 1)`, `--ease-drawer: cubic-bezier(0.32, 0.72, 0, 1)`
- Press feedback: `scale(0.97)` on `:active` (`140ms`)
- Hover elevation: `translateY(-2px)` + layered shadow gated behind `@media (hover: hover) and (pointer: fine)` (`200ms`)
- Staggered entrance: `320ms` fade+lift, `35ms` step, capped at 8 items via `IntersectionObserver`
- AJAX panel transitions: Shimmer skeleton placeholder + `220ms` reveal on swap
- Progress indicators: `600ms` SVG radial ring & bar fill animation
- All positional motion collapses cleanly under `@media (prefers-reduced-motion: reduce)`

