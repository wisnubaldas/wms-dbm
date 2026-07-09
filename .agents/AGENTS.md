# Project Agent Guidelines — Next DBM WMS (Blade + jQuery + Modernize / Bootstrap 5)

> Panduan untuk membangun sistem operasional **Gudang (WMS)** menggunakan arsitektur **Laravel Monolith**.
> UI dibangun menggunakan **Blade**, **jQuery murni**, dan **Bootstrap 5** melalui template **Modernize**.
> Utamakan kejelasan, kecepatan eksekusi, dan kemudahan _maintenance_.

## 0. Anatomi Folder Agent

Seluruh konteks non-runtime yang digunakan AI agent dipusatkan di folder `.agents` agar root project tetap fokus pada source code Laravel.

```text
.agents/
├── AGENTS.md                  ← Instruksi utama agent
└── resource/
    ├── flow-bisnis/           ← User story, DDL, SOP, dan dokumen domain WMS
    ├── modernize-bootstrap/   ← Referensi UI Bootstrap 5 Modernize
    ├── plans/                 ← Rencana implementasi dan keputusan terkonfirmasi
    └── tools/                 ← Tool pendukung khusus agent
```

Aturan akses konteks:

1. Baca `.agents/AGENTS.md` sebelum melakukan perubahan kode.
2. Baca `.agents/resource/flow-bisnis` sebelum mengimplementasikan fitur bisnis.
3. Gunakan `.agents/resource/modernize-bootstrap` hanya sebagai referensi atau sumber aset UI; jangan menjadikannya runtime dependency.
4. Jangan meletakkan source code aplikasi, generated build, cache, atau dependency package di dalam `.agents`.

## 1. Stack & Arsitektur Utama

| Layer               | Teknologi                                                          |
| ------------------- | ------------------------------------------------------------------ |
| Arsitektur          | Laravel Monolith (Multi-Page Application)                          |
| Backend & Routing   | Laravel versi terbaru, PHP 8.3+                                    |
| Frontend UI         | Laravel Blade Components (`<x-component>`)                         |
| Interaktivitas (JS) | **jQuery 3.7.1** (TIDAK ADA React, Vue, atau Alpine)               |
| CSS Framework       | **Bootstrap 5** (compile Vite) — **Modernize theme**               |
| CSS Format          | **CSS/SCSS**. Entry point: `resources/css/app.css` atau `app.scss` |
| Build Tools         | Vite (bundling + minifying aset, bukan SPA)                        |
| Backend Pattern     | Invokable Action Classes (PHP Native, tanpa package)               |
| Testing             | Pest PHP                                                           |

### Core JS Libraries (wajib di setiap halaman)

| Library   | Versi  | Fungsi                  |
| --------- | ------ | ----------------------- |
| jQuery    | ^3.7.1 | DOM manipulation / AJAX |
| Bootstrap | ^5.3.0 | UI Framework            |

### Standard UI Libraries (install via npm, bundle via Vite)

| Library              | Versi    | Fungsi                        |
| -------------------- | -------- | ----------------------------- |
| simplebar            | ^6.2.1   | Custom scrollbar (sidebar)    |
| sweetalert2          | ^11.7.32 | Dialog konfirmasi/notifikasi  |
| select2              | ^4.1.0   | Enhanced select dropdown      |
| datatables.net       | ^1.13.6  | Tabel operasional             |
| datatables.net-bs5   | ^1.13.8  | DataTables Bootstrap 5        |
| bootstrap-datepicker | ^1.10.0  | Date picker                   |
| daterangepicker      | ^3.1.0   | Date range picker             |
| inputmask            | ^5.0.8   | Input masking                 |
| jquery-validation    | ^1.19.5  | Form validation               |
| moment               | ^2.29.4  | Date handling                 |

---

## 2. LARANGAN KERAS (Negative Prompts)

Larangan ini **MUTLAK**. AI dilarang keras melanggar aturan di bawah ini:

- **DILARANG** menggunakan React, Vue, Svelte, Inertia.js, Alpine.js, atau Livewire. Proyek ini menggunakan Blade dan jQuery.
- **DILARANG** menggunakan TypeScript. Seluruh file JS adalah Vanilla JS dengan ekstensi `.js`.
- **DILARANG** membangun arsitektur _Single Page Application_ (SPA) atau menggunakan _client-side routing_. Semua _routing_ ditangani oleh `routes/web.php` Laravel.
- **DILARANG** mencampuradukkan kode PHP (tag `{{ }}` atau `<?php ?>`) di dalam blok `<script>` atau file `.js` terpisah (_Spaghetti Code_).
- **DILARANG** meletakkan _business logic_ yang kompleks di sisi _client_ (JavaScript). Semuanya wajib dihitung di Laravel Actions.
- **DILARANG** menggunakan **Tailwind CSS**. Gunakan **Bootstrap 5** exclusively.
- **DILARANG** menggunakan plain CSS (`.css`) manual secara berlebihan. Utamakan penggunaan _utility classes_ bawaan Bootstrap.
- **DILARANG** menginstall Tailwind CSS atau framework lain selain Bootstrap 5.
- **DILARANG** menggunakan komponen native **@keenthemes/ktui**. Buat komponen secara mandiri atau gunakan referensi dari theme Modernize.

---

## Aturan Implementasi

- Pattern target project adalah Controller -> Action -> Service -> Query Object -> Model / DB.
- Otorisasi & RBAC modern menggunakan kombinasi Spatie Permission + Laravel Policy + Menu Permission (menghapus `binary-cats/laravel-rbac`).
- **Gunakan Invokable Action Class Organik**: Action class dibuat murni menggunakan fitur bawaan PHP (`__invoke()`) tanpa _package_ tambahan seperti `lorisleiva`. Ini memastikan kode lebih bersih, minim _magic_, dan sangat mudah di-_trace_.
- Gunakan Action class untuk mewakili satu use-case bisnis spesifik, Service class untuk proses bisnis yang kompleks, dan Query Object untuk query SELECT kompleks/reporting. CRUD sederhana dapat menggunakan Eloquent secara langsung.
- Controller tidak boleh langsung membuat instance Action/Service/Query Object/Model dengan `new`; gunakan dependency injection Laravel container.
- Jangan menambah pattern baru di luar Action, Service, Query Object, DTO, atau Eloquent secara langsung. Pattern lama yang campur aduk (Domain/UseCase/helper/query langsung) dirapikan bertahap saat module terkait disentuh. Jangan memindahkan semua sekaligus jika tidak termasuk scope task.

## 3. Struktur Direktori

AI wajib mengikuti pemisahan fitur ini di dalam folder standar Laravel:

```text
monolith/
├── app/
│   ├── Actions/            ← Use-case bisnis spesifik (Invokable Class PHP)
│   ├── DTOs/               ← Data Transfer Objects
│   ├── Http/
│   │   └── Controllers/    ← Controller tipis (menerima Request, panggil Action/View)
│   ├── Models/             ← Eloquent Models
│   ├── Policies/           ← Laravel Policy untuk Otorisasi (RBAC)
│   ├── Queries/            ← Query Objects untuk kompleks SELECT/Reporting
│   └── Services/           ← Proses bisnis kompleks / domain logic re-usable
├── resources/
│   ├── css/
│   │   └── app.css         ← Vite CSS entry point (Bootstrap 5)
│   ├── js/
│   │   ├── app.js          ← Vite entry JS
│   │   ├── utils.js        ← Helper global
│   │   └── modules/        ← Modul jQuery per fitur (Revealing Module Pattern)
│   └── views/
│       ├── components/     ← Blade Components untuk UI Bootstrap 5
│       ├── layouts/
│       │   ├── app.blade.php   ← Master layout (Modernize structure)
│       │   ├── topbar.blade.php
│       │   ├── sidebar.blade.php
│       │   └── footer.blade.php
│       └── pages/          ← File Blade utama per halaman/fitur
├── public/
│   └── images/             ← Logo, favicon, default assets
├── routes/
│   └── web.php
├── tests/                  ← Pest PHP Testing
│   ├── Feature/            ← Test endpoint/alur fitur lengkap
│   └── Unit/               ← Test class individu (Action, Service, Query)
└── vite.config.js
```

### Custom Footer
Footer ditempatkan di dalam `.body-wrapper`, setelah content area. Jangan ikuti demo Modernize yang tidak memiliki footer jika proyek membutuhkannya.

```html
<footer class="footer text-center py-3">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <span class="text-muted">© {{ date('Y') }} DBM WMS — All rights reserved.</span>
      </div>
    </div>
  </div>
</footer>
```

---

## 4. Aturan UI — Bootstrap 5 Modernize Theme

### HTML Layout Structure (Wajib)

Semua halaman wajib mengikuti struktur Modernize theme. Buat komponen secara mandiri tanpa bergantung pada plugin native selain bawaan theme. Gunakan Bootstrap 5 utility classes (`d-flex`, `container-fluid`, dll).

Struktur HTML layout lengkap Modernize yang wajib diikuti:
```html
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
    <!-- Meta, title, Vite CSS/JS -->
</head>
<body class="link-sidebar">
  <!-- Preloader -->
  <div class="preloader">...</div>
  
  <div id="main-wrapper">
    <!-- Sidebar -->
    <aside class="left-sidebar with-vertical">
      <x-layouts.sidebar />
    </aside>
    
    <div class="page-wrapper">
      <!-- Header/Topbar -->
      <header class="topbar">
        <div class="with-vertical">
            <x-layouts.topbar />
        </div>
      </header>
      
      <!-- Content Area -->
      <div class="body-wrapper">
        <div class="container-fluid">
          <!-- Breadcrumb -->
          <x-layouts.breadcrumb title="Page Title" subtitle="Home" />
          
          <!-- Page Content -->
          
          <!-- Footer -->
          <x-layouts.footer />
        </div>
      </div>
    </div>
  </div>
  
  <div class="dark-transparent sidebartoggler"></div>
</body>
</html>
```

Atribut wajib di `<html>`: `data-bs-theme`, `data-color-theme`, `data-layout`.

### Sidebar Components
Komponen sidebar harus menggunakan referensi class berikut agar layout bekerja dengan JS Modernize:
- `sidebar-nav`, `scroll-sidebar`, `data-simplebar` untuk container scroll
- `sidebarnav` (ul id)
- `sidebar-item`, `sidebar-link`, `has-arrow`
- `nav-small-cap` (section header)
- `collapse first-level`, `two-level`, `three-level` (dropdown)
- `brand-logo` (logo wrapper)
- Active state classes: `.active`, `.in`, `.selected` (diurus via JS `sidebarmenu.js` atau backend rendering)

### Header/Topbar Components
Komponen utama di topbar meliputi:
- Navbar structure (`navbar navbar-expand-lg`)
- Sidebar toggler (`#headerCollapse`, `.sidebartoggler`)
- Search modal trigger
- Dark/Light mode toggle (`.moon` / `.sun`)
- Notification dropdown & Profile dropdown
- Quick links

### Breadcrumb Component
Gunakan breadcrumb card pattern khas Modernize:
```html
<div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
  <div class="card-body px-4 py-3">
    <div class="row align-items-center">
      <div class="col-9">
        <h4 class="fw-semibold mb-8">{{ $title }}</h4>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a class="text-muted text-decoration-none" href="#">{{ $subtitle }}</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">{{ $title }}</li>
          </ol>
        </nav>
      </div>
      <div class="col-3">
        <div class="text-center mb-n5">
          <!-- Gunakan image yang sesuai dengan desain modernize -->
          <img src="{{ Vite::asset('resources/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
        </div>
      </div>
    </div>
  </div>
</div>
```

### Grid & Spacing

Gunakan sistem utility Bootstrap 5 (`d-flex`, `row`, `col-*`, `gap-*`, `p-*`, `m-*`).

### Tabel Operasional

Wajib menggunakan komponen Blade DataTable yang menggunakan plugin **DataTables.net** terintegrasi dengan ekstensi **Bootstrap 5** (`datatables.net-bs5`), sesuai dengan referensi tema Modernize.
Lokasi komponen (referensi): `resources/views/components/datatable`.

Aturan Pembuatan DataTables:

1. **Gunakan DataTables.net-BS5**: Penggunaan _plugin_ `DataTables.net` diwajibkan untuk tabel operasional. Tabel harus mematuhi struktur HTML dari referensi tema Modernize:
```html
<div class="table-responsive">
  <table id="my_table" class="table table-striped table-bordered text-nowrap align-middle">
    <thead>...</thead>
    <tbody>...</tbody>
  </table>
</div>
```
2. **Load Order CSS/JS**:
```text
CSS: datatables.net-bs5/css/dataTables.bootstrap5.min.css
JS:  jQuery → Bootstrap → datatables.net/js/jquery.dataTables.min.js → init script
```
3. **Custom Filter Wajib**: Setiap pembuatan DataTables **harus** menyertakan custom filter form.
4. **Hilangkan Default Search**: Fitur pencarian bawaan (default search bar) dari DataTables wajib dihilangkan (`searching: false`).
5. **Custom Search Placement**: Pencarian data wajib menggunakan _custom search fields_ (form input pencarian khusus) yang diletakkan secara terpisah di dalam _card_ atau _container_ khusus di bagian atas tabel.
6. Semua pembuatan DataTable/Grid wajib menggunakan pagination (paging aktif).
7. DataTable di-reload via AJAX saat tombol Search diklik atau saat tombol Enter ditekan pada salah satu input pencarian.
8. Pengambilan ID baris untuk aksi (seperti Edit, Delete, dan lainnya) wajib menggunakan atribut `data-id` elemen tombol secara langsung (misal: `$(this).data('id')`), bukan melalui pendeteksian baris DataTables row (`tbl.row(row).data().id`), untuk menjamin kompatibilitas penuh pada viewport responsive.

---

## 5. Aturan Integrasi Frontend (Mencegah Spaghetti Code)

### Injeksi Data (PHP ke JS)

Data dari Laravel harus dikirim ke JS menggunakan **Data Attributes** atau **Global Window Object**.

**Cara Benar (Global Object untuk data masif):**

```html
<script>
    window.WMS_Config = {
        csrfToken: "{{ csrf_token() }}",
        baseUrl: "{{ url('/') }}",
        apiUrl: "{{ url('/api') }}",
        pageData: @json($data)
    };
</script>
```

### JavaScript: Pola Modul

Gunakan pola **Revealing Module Pattern** (RMP) untuk logika form, AJAX, dan validasi per fitur di `resources/js/modules/*.js`. Buat komponen interaktif (Menu, Select, Modal) secara mandiri berbasis Bootstrap 5.

```javascript
// resources/js/modules/barang.js
const ModulBarang = (function ($) {
    const DOM = { btnDelete: ".btn-delete-barang" };

    const bindEvents = function () {
        $(document).on("click", DOM.btnDelete, handleDelete);
    };

    const handleDelete = function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        // Logika AJAX ke backend
        // Tampilkan notifikasi (Toast/Alert) menggunakan komponen Bootstrap 5
    };

    return {
        init: function () {
            bindEvents();
        },
    };
})(jQuery);
```

---

## 6. Aturan Backend (Laravel & Testing)

### Thin View, Thick Action

- **Controller Tipis:** Controller hanya bertugas menerima _Request_, memanggil Action, dan me-return _Response_ (Blade/JSON). Dilarang menaruh aturan bisnis di Controller.
- **Invokable Actions (Organik):** Setiap _use case_ bisnis operasional gudang dibuat sebagai _class_ murni tanpa ekstensi _package_ eksternal. Letakkan logika pada _magic method_ `__invoke()`. Manfaatkan _dependency injection_ bawaan Laravel pada _constructor_ Action tersebut.

### Testing Framework

- **Wajib Pest PHP:** Seluruh pengujian otomatis ditulis menggunakan framework Pest PHP.
- **Gaya Fungsional:** Gunakan sintaks fungsional (`test()` atau `it()`) dan _chaining assertion_ `expect()`. Dilarang menulis _test_ menggunakan kelas PHPUnit klasik.

---

## 7. Aturan Penggunaan Eksternal Library (Plugin/Packages) & Vite

Proyek ini menggunakan **Bootstrap 5** dan theme **Modernize**. 
Perhatikan bahwa Modernize asli menggunakan Gulp (`@@include()`), sedangkan proyek ini menggunakan **Vite + Blade `<x-component>`**. Semua partial Modernize diadaptasi sebagai Blade component.

- **Theme JS Dependencies (Adaptasi Vite):**
  File-file JS core theme harus diimport di `resources/js/app.js`:
  - `app.init.js` (Config object)
  - `theme.js` (Tooltips, popovers, preloader)
  - `app.min.js` (Sidebar/layout toggle logic)
  - `sidebarmenu.js` (Active menu detection)
  - `simplebar` (Install via npm, wajib untuk sidebar scrollbar)

- **On-Demand Components:**
  Komponen-komponen UI dari demo (misal form advanced, chart) jangan dibuat/diimport sampai benar-benar dibutuhkan oleh project WMS ini (seperti Login, Dashboard, DataTables). Komponen yang tidak relevan dengan kebutuhan fitur spesifik tidak perlu dibuat.

- **Theme Reference:**
    - `.agents\resource\modernize-bootstrap\dist`: Contoh theme hasil build yang sudah jadi.
    - `.agents\resource\modernize-bootstrap\package\demos`: Theme lengkap yang masih mentah. Jadikan referensi utama untuk melihat bentuk akhir HTML/CSS komponen.
    - `.agents\resource\modernize-bootstrap\package\starterkit`: Theme awal yang bisa diadopsi di awal pembuatan project.

**Aturan wajib:**

- **Komponen Native:** DILARANG menggunakan @keenthemes/ktui. Buat komponen secara mandiri menggunakan Bootstrap 5 dan referensi dari Modernize.
- **Frontend Plugin Asset:** Dependensi UI disesuaikan dengan kebutuhan Bootstrap 5 dan dibundle via Vite.

---

## 8. Template & Design Reference

Template referensi UI: **Modernize Bootstrap 5 Theme**.

- Selalu rujuk ke folder `.agents\resource\modernize-bootstrap` untuk mengadopsi HTML structure dan component styling.
- **Icon Policy:**
  - **Primary:** Gunakan **Tabler Icons** (`ti ti-*`) sebagai standar utama seluruh icon dalam aplikasi. Modernize theme secara default menggunakan set ikon tersebut.
  - **Secondary:** **Solar Icons** (via Iconify) disiapkan untuk kebutuhan mendatang jika diperlukan, namun saat ini tidak wajib dan usahakan menggunakan Tabler Icons.

## 9. Aturan Master Data (Generic Action Pattern)

Untuk entitas Master Data yang pada dasarnya memiliki struktur data yang identik atau berbagi tabel yang sama (contoh: _Business Partners_ seperti Customer, Consignee, Shipper, Airline, dsb), **WAJIB** menggunakan pola **Generic Action & DataTable**.

- Hindari duplikasi kode dengan tidak membuat Controller/Action terpisah untuk tiap entitas jika logic dan tabel utamanya sama.
- Buat satu _Generic Action_ (misal: `ListBusinessPartnerAction`) yang membaca parameter dinamis dari _Route_ (misal: `/master-data/business-partner/{role}`).
- Parameter ini digunakan untuk menyesuaikan query pada DataTable, membedakan judul halaman, serta menginisialisasi UI tanpa harus membuat puluhan file yang redundan.

## 10. Test-Driven Development (TDD)

- **Wajib TDD:** AI **WAJIB** membuat _unit test_ atau _feature test_ terlebih dahulu menggunakan Pest PHP sebelum menulis baris kode implementasi (eksekusi) dari suatu fitur.
- **Siklus Red-Green-Refactor:** Selalu terapkan alur di mana tes gagal lebih dulu (Red), kemudian tulis kode secukupnya agar tes berlalu (Green), dan lakukan refactoring jika perlu.

## 11. Standarisasi Docstrings & Komentar Kode

Setiap penulisan kode atau pembuatan file _script_ baru, AI **WAJIB** menyertakan _docstrings_ atau komentar penjelasan yang akurat dan sesuai dengan logika kode yang ditulis. Berikut adalah standarisasi format yang harus digunakan:

### PHP (PHPDoc)

Gunakan format standar PHPDoc untuk seluruh Class, Method, dan Property di Controller, Action, Model, dan komponen PHP lainnya.

```php
/**
 * Deskripsi singkat mengenai fungsi action/method ini.
 *
 * @param Type $varName Deskripsi parameter.
 * @return Type Deskripsi nilai kembalian.
 * @throws ExceptionType Jika ada exception yang mungkin terjadi.
 */
```

### JavaScript (JSDoc)

Gunakan format JSDoc untuk fungsi, modul (Revealing Module Pattern), dan event handler di file Vanilla JS/jQuery.

```javascript
/**
 * Deskripsi singkat mengenai fungsi atau modul JS ini.
 *
 * @param {Type} varName - Deskripsi parameter.
 * @returns {Type} Deskripsi nilai kembalian.
 */
```

### HTML / Blade

Gunakan standar komentar HTML atau Blade untuk menjelaskan blok _layout_, _component_, atau _wrapper_ agar struktur visual mudah dipahami.

```blade
{{-- Deskripsi atau fungsi dari blok UI/Component Blade ini --}}
<div>...</div>

<!-- Deskripsi bagian layout utama HTML (misal: Header, Sidebar, Modal) -->
<div>...</div>
```

---

## 12. Acuan Wajib: Flow Bisnis & User Story

Folder **`.agents\resource\flow-bisnis`** adalah **acuan wajib** yang HARUS selalu dirujuk sebelum mengimplementasikan fitur apapun dalam proyek WMS ini.

> Setiap implementasi fitur WAJIB selaras dengan dokumen flow bisnis dan user story yang ada di folder ini. Jangan mengasumsikan alur kerja tanpa membaca referensi ini terlebih dahulu.

### Daftar Dokumen Referensi

| File                                                                                | Keterangan                                                                                                                                            |
| ----------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- |
| `.agents\resource\flow-bisnis\user-story-backlog-import-export-mau.md`              | User story & backlog untuk proses **Import/Export (MAU)** — gudang internasional, kepabeanan, dan manifest kargo                                      |
| `.agents\resource\flow-bisnis\user-story-gudang-domestik-incoming-outgoing.md`      | User story & backlog untuk proses **Gudang Domestik** — incoming (penerimaan barang) dan outgoing (pengiriman barang)                                 |
| `.agents\resource\flow-bisnis\WMS_Cargo_Phase1_MVP_Database_Documentation.md`       | Dokumentasi database MVP Phase 1 — struktur tabel, relasi, dan field yang disepakati                                                                  |
| `.agents\resource\flow-bisnis\ddl_migration.md`                                     | DDL script Phase 1 MVP — CREATE TABLE lengkap dengan tipe data, constraint, dan foreign key                                                           |
| `.agents\resource\flow-bisnis\CIMP-34thEdition2014.pdf`                             | Standar internasional CIMP (Cargo Interchange Message Procedures) edisi ke-34 — acuan format dokumen kargo                                            |
| `.agents\resource\flow-bisnis\manifest_fedex.pdf`                                   | Contoh manifest FedEx sebagai referensi format dokumen pengiriman kargo nyata                                                                         |
| [CEISA 4.0 Portal User Manual](https://usermanualceisa40.gitbook.io/portal-ceisa40) | User manual resmi sistem **CEISA 4.0** milik Bea Cukai Indonesia — acuan wajib untuk fitur kepabeanan (SPPB, PEB, BC 11, Pecah PU, customs clearance) |

### Aturan Penggunaan

1. **Baca Sebelum Implementasi**: Sebelum membuat Controller, Action, atau View baru, AI **WAJIB** membaca dokumen user story yang relevan di folder `.agents\resource\flow-bisnis` untuk memahami alur bisnis yang benar.
2. **Validasi Fitur Terhadap User Story**: Setiap fitur yang diimplementasikan harus dapat dipetakan ke minimal satu _user story_ yang terdapat dalam dokumen referensi.
3. **Prioritas Backlog**: Urutan pengerjaan fitur mengikuti prioritas yang sudah didefinisikan dalam user story backlog. Jangan mengerjakan fitur yang belum ada dalam backlog tanpa konfirmasi eksplisit dari user.
4. **Konsistensi Terminologi**: Gunakan terminologi bisnis (nama field, nama proses, nama dokumen) yang konsisten dengan yang tertulis di dokumen flow bisnis. Hindari menggunakan istilah teknis yang tidak sesuai dengan konteks operasional gudang.
5. **Database Sesuai Dokumentasi**: Struktur database yang diimplementasikan harus selaras dengan `WMS_Cargo_Phase1_MVP_Database_Documentation.md` dan `ddl_migration.md`. Jika ada perubahan skema, diskusikan terlebih dahulu dengan user.
6. **Standar Dokumen Kargo**: Untuk fitur yang berkaitan dengan dokumen kargo internasional, rujuk `CIMP-34thEdition2014.pdf` dan `manifest_fedex.pdf` sebagai standar format yang benar.
7. **Referensi Kepabeanan CEISA 4.0**: Untuk fitur yang berkaitan dengan proses kepabeanan (customs clearance, SPPB, PEB, BC 11, Pecah PU, dokumen impor/ekspor), AI **WAJIB** merujuk ke [CEISA 4.0 Portal User Manual](https://usermanualceisa40.gitbook.io/portal-ceisa40) untuk memastikan alur, terminologi, dan format dokumen sesuai dengan sistem Bea Cukai Indonesia yang berlaku.

### MCP Server — CEISA 4.0 Documentation

Dokumentasi CEISA 4.0 tersedia sebagai **MCP Server** yang dapat diakses langsung oleh AI agent tanpa perlu membuka browser. Gunakan server ini saat mengerjakan fitur kepabeanan agar referensi lebih akurat dan real-time.

**Endpoint MCP:**

```
https://usermanualceisa40.gitbook.io/portal-ceisa40/~gitbook/mcp
```

**Cara Konfigurasi (untuk Antigravity / VS Code MCP Client):**

```json
{
    "mcpServers": {
        "ceisa-docs": {
            "type": "http",
            "url": "https://usermanualceisa40.gitbook.io/portal-ceisa40/~gitbook/mcp"
        }
    }
}
```

**Kapan Digunakan:**

- Implementasi fitur SPPB / SPBM (Surat Persetujuan Pengeluaran Barang)
- Implementasi fitur PEB / PEN / KTKR (dokumen ekspor)
- Implementasi proses BC 11 (Pemberitahuan Pabean Impor)
- Implementasi Pecah PU (pemecahan pemberitahuan umum)
- Implementasi Portal Pengguna Jasa Bea Cukai
- Validasi terminologi, kode dokumen, dan alur customs clearance

## 13. Aturan Route Active State & Menu Navigation

Untuk memastikan navigasi Topbar dan Sidebar sinkron, **seluruh hirarki menu yang bersarang (nested) di config/menu.php WAJIB mengikuti pola penamaan rute berbasis titik (dot notation)** yang konsisten dengan nama fiturnya.

- Contoh pola route: module.feature.action (misal: import.flight.arrival).
- Penentuan menu aktif ( ctive state) di Sidebar maupun Topbar wajib menggunakan pencocokan wildcard atau
  outeIs('prefix.\*').
- Level 'Child Menu' harus didefinisikan dengan base route prefix (misal: import.flight.\*) atau memiliki properti penanda aktif seperti  ctive_pattern di config menu. Jika bernilai # saat masa development, UI tetap harus siap menerima logika pengecekan saat nama rute aslinya sudah diimplementasikan.

### Aturan Navigasi & Render Menu Level 3
1. **Sidebar Level 2 Fallback**: Karena sidebar secara default hanya merender maksimal 2 kedalaman level, menu parent Level 2 yang hanya berfungsi sebagai container (tanpa route) wajib memiliki URL fallback yang mengarah ke route dari children pertamanya. Ini menjamin menu tersebut bisa diklik, merender halaman dengan benar tanpa 404, dan mencapai state ctive.
2. **Topbar Apps Dropdown Dinamis**: Menu turunan Level 3 dirender secara dinamis di area Topbar menggunakan format Metis Menu atau Apps Dropdown. Dropdown ini HANYA akan muncul jika parent menu tersebut sedang terbuka/aktif.
3. **Route Binding Wajib**: Algoritma menu aktif bergantung sepenuhnya pada deteksi nama rute Laravel (equest()->routeIs()). Setiap rancangan menu baru (sekalipun untuk testing layout UI sementara) wajib dibuatkan Route::get() dummy di dalam outes/web.php agar status navigasinya dapat ditrack.
