# Modernize assets

Asset runtime Modernize berada di `public/vendor/modernize` dengan struktur asli:

- `css/` — stylesheet tema dan plugin
- `fonts/` — Tabler Icons, Font Awesome, flag icons, dan font plugin
- `images/` — logo, ilustrasi, avatar, background, serta gambar halaman
- `js/` — initializer dan script fitur bawaan template

Selain asset runtime, 58 file sumber SCSS disimpan di
`resources/scss/vendor/modernize` untuk kebutuhan kustomisasi tema mendatang.
File tersebut belum menjadi entry Vite karena aplikasi saat ini memakai CSS
hasil kompilasi resmi template.

Path dasar dikonfigurasi melalui `config/modernize.php`. Di Blade, gunakan pola berikut:

```blade
<img src="{{ asset(config('modernize.asset_path').'/images/profile/user-1.jpg') }}" alt="Pengguna">
```

## Strategi bundling

Demo asli memakai Gulp untuk menyalin `node_modules` ke `assets/libs`. Project ini tetap memakai Vite:

- Bootstrap dan jQuery di-import dari `resources/js/app.js` agar tidak dimuat dua kali.
- CSS inti Modernize dimuat langsung dari layout karena URL relatif font/gambar sudah sesuai dengan struktur asset asli.
- Script fitur di `js/` tidak dimuat global. Muat hanya pada halaman yang membutuhkan melalui `@push('scripts')`.
- Library pihak ketiga tetap ditambahkan sebagai dependency npm dan di-import per fitur. Jangan menyalin `node_modules` ke folder publik.

Contoh script halaman:

```blade
@push('scripts')
    <script src="{{ asset(config('modernize.asset_path').'/js/dashboards/dashboard.js') }}"></script>
@endpush
```

Script dashboard di atas membutuhkan ApexCharts; pasang dan import dependency tersebut sebelum digunakan.
