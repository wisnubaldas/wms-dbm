# Perbaikan AGENTS.md — Sinkronisasi dengan Referensi Modernize Bootstrap

Berdasarkan audit dan feedback user, berikut rencana perbaikan AGENTS.md.

## Proposed Changes

### 1. Section 1 — Stack & Arsitektur Utama

#### [MODIFY] [AGENTS.md](file:///c:/Users/ibnueshe/Documents/Belajar/bootstrap2-admin/.agents/AGENTS.md)

**Perubahan:**

- Update versi jQuery dari `^3.5.1` → `^3.7.1`
- Tambahkan `simplebar` ke Core JS Libraries
- Tambahkan `sweetalert2`, `select2` sebagai Standard UI Libraries

```diff
 | jQuery    | ^3.5.1 | DOM manipulation / AJAX |
+| jQuery    | ^3.7.1 | DOM manipulation / AJAX |

+### Standard UI Libraries (install via npm, bundle via Vite)
+| Library      | Versi    | Fungsi                        |
+| ------------ | -------- | ----------------------------- |
+| simplebar    | ^6.2.1   | Custom scrollbar (sidebar)    |
+| sweetalert2  | ^11.7.32 | Dialog konfirmasi/notifikasi  |
+| select2      | ^4.1.0   | Enhanced select dropdown      |
+| datatables.net    | ^1.13.6 | Tabel operasional        |
+| datatables.net-bs5| ^1.13.8 | DataTables Bootstrap 5   |
+| bootstrap-datepicker | ^1.10.0 | Date picker            |
+| daterangepicker   | ^3.1.0  | Date range picker        |
+| inputmask         | ^5.0.8  | Input masking            |
+| jquery-validation | ^1.19.5 | Form validation          |
+| moment            | ^2.29.4 | Date handling            |
```

---

### 2. Section 4 — Aturan UI: Tambah Skeleton Layout HTML

**Perubahan:** Tambahkan dokumentasi struktur HTML layout lengkap Modernize agar AI agent selalu konsisten.

Akan menambahkan:

- Skeleton HTML lengkap (`#main-wrapper` → `page-wrapper` → `body-wrapper`)
- Attributes wajib di `<html>` (`data-bs-theme`, `data-color-theme`, `data-layout`)
- Preloader pattern
- Mapping ke Blade x-component

---

### 3. Section 4 — Dokumentasi Sidebar Classes

**Perubahan:** Tambahkan referensi class-class kunci sidebar Modernize.

Akan mendokumentasikan:

- `sidebar-nav`, `scroll-sidebar`, `data-simplebar`
- `sidebarnav` (ul id)
- `sidebar-item`, `sidebar-link`, `has-arrow`
- `nav-small-cap` (section header)
- `collapse first-level`, `two-level`, `three-level`
- `brand-logo` (logo wrapper)
- Active state classes: `.active`, `.in`, `.selected`

---

### 4. Section 4 — Dokumentasi Topbar/Header Components

**Perubahan:** Tambahkan deskripsi komponen topbar sesuai Modernize.

Akan mendokumentasikan:

- Navbar structure (`navbar navbar-expand-lg`)
- Sidebar toggler (`#headerCollapse`, `.sidebartoggler`)
- Search modal trigger
- Dark/Light mode toggle (`.moon` / `.sun`)
- Notification dropdown
- Profile dropdown
- Quick links area

---

### 5. Section 4 — Tambah Breadcrumb Modernize

**Perubahan:** Dokumentasikan breadcrumb card pattern khas Modernize.

```html
<div
    class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4"
>
    <div class="card-body px-4 py-3">
        <div class="row align-items-center">
            <div class="col-9">
                <h4 class="fw-semibold mb-8">{{ $title }}</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a
                                class="text-muted text-decoration-none"
                                href="..."
                                >{{ $subtitle }}</a
                            >
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            {{ $title }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="col-3">
                <img src="..." class="img-fluid mb-n4" />
            </div>
        </div>
    </div>
</div>
```

---

### 6. Section 4 — Update DataTables Load Order

**Perubahan:** Tambahkan load order CSS/JS yang benar dan table HTML pattern.

```
CSS: datatables.net-bs5/css/dataTables.bootstrap5.min.css
JS:  jQuery → Bootstrap → datatables.net/js/jquery.dataTables.min.js → init script
```

Table HTML pattern:

```html
<div class="table-responsive">
    <table
        id="..."
        class="table table-striped table-bordered text-nowrap align-middle"
    ></table>
</div>
```

---

### 7. Section 8 — Update Icon Policy

**Perubahan:**

- **Primary:** Tabler Icons (`ti ti-*`) — standar utama
- **Secondary (prepared):** Solar Icons via Iconify — disiapkan untuk kebutuhan mendatang, belum wajib digunakan

---

### 8. Section 7 — Dokumentasi JS Dependencies & Vite Context

**Perubahan:** Tambahkan daftar theme JS files yang perlu diadaptasi ke Vite:

| File Theme       | Fungsi                               | Adaptasi Vite                  |
| ---------------- | ------------------------------------ | ------------------------------ |
| `app.init.js`    | Config object (layout, theme, color) | Import di `app.js`             |
| `theme.js`       | Tooltips, popovers, preloader        | Import di `app.js`             |
| `app.min.js`     | Sidebar/layout toggle logic          | Import di `app.js`             |
| `sidebarmenu.js` | Active menu detection                | Import di `app.js`             |
| `simplebar`      | Sidebar scrollbar                    | `npm install`, import via Vite |

---

### 9. Klarifikasi Build Tool & x-component

**Perubahan:** Perjelas bahwa:

- Modernize menggunakan Gulp + `@@include()` → proyek ini menggunakan **Vite + Blade `<x-component>`**
- Mapping: `@@include("partials/sidebar.html")` → `<x-layouts.sidebar />`
- Semua partial Modernize diadaptasi sebagai Blade component, bukan copy-paste

---

### 10. Tambah Aturan On-Demand Component

**Perubahan:** Tambahkan aturan bahwa komponen UI dari demo hanya dibuat saat dibutuhkan oleh fitur project. Tidak perlu membuat semua 129 halaman demo.

Komponen yang dibutuhkan sekarang:

- Layout (sidebar, topbar, breadcrumb, footer)
- Login/Authentication pages
- Dashboard
- DataTables (untuk operasional WMS)

---

### 11. Library NPM yang Perlu Diinstall

Library yang berguna dan dibutuhkan untuk project WMS:

| Library                                 | Kegunaan WMS                                  |
| --------------------------------------- | --------------------------------------------- |
| `simplebar`                             | Sidebar scrolling                             |
| `sweetalert2`                           | Konfirmasi delete, alert                      |
| `select2`                               | Dropdown master data (customer, airline, dll) |
| `datatables.net` + `datatables.net-bs5` | Tabel operasional                             |
| `bootstrap-datepicker`                  | Input tanggal                                 |
| `daterangepicker` + `moment`            | Filter tanggal range                          |
| `inputmask`                             | Format AWB, kode HS                           |
| `jquery-validation`                     | Validasi form                                 |

---

### 12. Section 3 — Tambah Custom Footer

**Perubahan:** Tambahkan `footer.blade.php` ke struktur dan berikan contoh pattern:

```html
<footer class="footer text-center py-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <span class="text-muted"
                    >© {{ date('Y') }} DBM WMS — All rights reserved.</span
                >
            </div>
        </div>
    </div>
</footer>
```

Footer ditempatkan di dalam `.body-wrapper`, setelah content area.

---

## Verification Plan

### Manual Verification

- Review AGENTS.md setelah update untuk memastikan semua section konsisten
- Cross-check dengan file-file referensi di `demos/src/main/partials/`
- Pastikan tidak ada konflik antar section
