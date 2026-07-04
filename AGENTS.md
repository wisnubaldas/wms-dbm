# AGENTS.md - Next Domestik (Laravel Monolith Version)

## Ringkasan
Dokumen ini komprehensif — untuk pekerjaan spesifik, pecah menjadi prompt fokus (mis. "implementasi API X", "migrasi tabel Y"). Sebelum perubahan besar, gunakan checklist dan implementation_plan.md yang disetujui.

## Identitas Project
- **Nama Aplikasi:** Next Domestik
- **Jenis Aplikasi:** Sistem gudang domestik lini 1 Bandara Soekarno-Hatta. Aplikasi ini dikembangkan sebagai sistem baru modular tanpa menyertakan proses migrasi otomatis dari sistem lama (clean slate/pembangunan dari awal).
- **Stack Teknologi Utama:**
  - **Framework Monolith:** Dialihkan sepenuhnya ke Laravel versi terbaru dengan Blade dan React JS yang berjalan berdampingan di dalam satu repository tunggal (tidak ada pemisahan folder frontend & backend terpisah). Wajib menggunakan JavaScript murni (bukan TypeScript) di frontend.
  - **Frontend, Build Tools, dan UI Framework Legacy:** 
  Dialihkan sepenuhnya ke Laravel versi terbaru dengan Blade dan React JS murni (bukan TypeScript) yang berjalan berdampingan (tanpa pemisahan folder frontend & backend).
  - **Proyek ini menggunakan Vite sebagai build tool**. Jika ada entry point aset React baru, AI wajib memperbarui file vite.config.js dan menggunakan directive @vite di dalam Blade.
  - **Aturan UI Bootstrap 2:** Aplikasi mewajibkan penggunaan referensi desain dari Bootstrap 2. AI HANYA BOLEH menggunakan file CSS Bootstrap 2. DILARANG KERAS mengimpor jQuery atau file JavaScript bawaan Bootstrap 2 (bootstrap.js). Untuk fungsi UI interaktif (seperti Dropdown, Modal, Tabs), AI wajib membangun ulang perilakunya murni menggunakan state React (misal: toggle class CSS open, active, atau in menggunakan useState). Aturan mengenai Shadcn UI, Tailwind CSS, dan Radix UI dihapus total.
  - **Single Database:** Menyederhanakan konteks dari multi-database menjadi satu koneksi database utama yaitu `gudang_domestik_new`. Aturan fallback ke database lain dihilangkan.

---

# AI Development Rules

## Active Skills
AI Agent harus mengaktifkan dan mengutamakan keahlian/kapabilitas teknis berikut selama proses penulisan kode:
- `laravel-architecture`
- `eloquent-audit`
- `permissions-audit`
- `laravel-database-expert`
- `laravel-security`
- `php-best-practices`

## Project Architecture
Struktur arsitektur aplikasi harus mematuhi batas-batas tanggung jawab (boundary) berikut:
- **DTO for API boundary:** Gunakan Data Transfer Object (DTO) untuk menangani input dan output pada batas API atau antar-layer guna memastikan tipe data yang ketat.
- **No business logic in Controllers:** Controller hanya bertindak sebagai pengatur lalu lintas data (HTTP layer). Controller menerima request, memanggil kelas use case, dan mengembalikan response. Tidak boleh ada logika bisnis di dalam Controller.
- **FormRequest for all validation:** Semua logika validasi input HTTP wajib menggunakan kelas Laravel `FormRequest` tersendiri. Logika validasi dilarang ditulis langsung di dalam method Controller.
- **Eloquent models only for persistence and relationships:** Model Eloquent hanya digunakan untuk mendefinisikan skema persistence (penyimpanan database), query scope dasar, dan relasi antar tabel. Logika bisnis operasional dilarang ditulis di dalam Model.
- Aplikasi wajib mengikuti pola *Action-Based Architecture* untuk memastikan kode tetap modular, testable, terisolasi, dan mudah dipelihara oleh agen:

```text
app/
├── Http/
│   ├── Controllers/    # Slim (Hanya untuk Request/Response handling saja)
│   └── Requests/       # Form Request (Tempat mutlak semua Validation logic)
├── Services/           # Shared Business logic kompleks (Optional jika melibatkan multi-actions)
└── Actions/            # Single-purpose classes (Pola UTAMA yang paling disukai)
```

## Coding Rules
- **Use constructor dependency injection:** Gunakan injeksi ketergantungan melalui constructor secara eksplisit untuk memasukkan kelas pendukung, Action, atau Repository ke dalam kelas yang membutuhkannya.
- **Use Action classes for use cases:** Use lorisleiva/laravel-actions for use cases: Setiap use case bisnis tunggal harus diisolasi menggunakan package lorisleiva/laravel-actions. AI wajib menggunakan trait AsAction dan menempatkan seluruh business logic di dalam method handle(). Hindari membuat kelas Action berupa Plain Old PHP Object (POPO) dari nol.
- **Pest PHP for Testing:** Framework pengujian yang digunakan adalah Pest PHP. Dilarang menulis pengujian menggunakan sintaks kelas PHPUnit konvensional. Gunakan sintaks spesifik Pest seperti fungsi test(), it(), dan chaining API expect() untuk melakukan asersi.
- **Use Repository interfaces:** Gunakan interface untuk Repository guna mengabstraksi query database dari logika bisnis, sehingga memudahkan pengujian komponen secara terisolasi.
- **Avoid static helpers unless pure functions:** Hindari penggunaan fungsi pembantu statis (`static helpers`) kecuali jika berupa fungsi murni (`pure functions`) yang tidak memiliki side effect dan tidak bergantung pada state luar.
- **Generate complete file tree before coding:** AI Agent wajib menghasilkan struktur pohon file (`file tree`) yang lengkap dan jelas sebelum mulai menulis kode implementasi pada task baru agar arsitektur tetap teratur.

---

## Alur Verifikasi & Penanganan Error
Jika verifikasi lint/test gagal, model harus melaporkan kegagalan secara spesifik, tidak menyebut pekerjaan selesai, dan tidak mengabaikan error untuk menyelesaikan task. 

Sebelum mengubah kode, isi 6 field analisis dampak ini:
1. Modul lama yang terdampak
2. Data legacy yang dipakai
3. Target data baru di `gudang_domestik_new`
4. Status fitur (sementara/permanen)
5. Dampak alur user
6. Batas scope pekerjaan

*Jika salah satu field tidak bisa diisi, STOP dan minta klarifikasi kepada user.*

## Urutan Prioritas Pengembangan (Berdasarkan User Story Gudang Domestik)
Pengembangan fitur mengikuti prioritas operasional berikut:

### Prioritas P0 (Wajib untuk Operasional Utama Harian / MVP Inti)
1. **Domestik Outgoing - Acceptance / Cargo Weighing Proof (CWP) / Bukti Timbang Barang (BTB):** Pembuatan dokumen, proses penimbangan cargo, pelacakan nomor CWP otomatis.
2. **Domestik Outgoing - Cashier / Official Receipt (OR) / Invoice:** Proses pembayaran cargo outgoing, validasi CWP tidak boleh dibayar dua kali.
3. **Domestik Incoming - Breakdown Checklist:** Pemeriksaan cargo yang masuk dari penerbangan, pencatatan Flight dan SMU, auto-generate Breakdown Number.
4. **Domestik Incoming - Storage Incoming:** Penempatan cargo incoming ke area penyimpanan/gudang sebelum diserahkan.
5. **Domestik Incoming - Cargo Out / Delivery Order (DO):** Pengeluaran cargo incoming kepada customer, auto-generate DO Number.
6. **Domestik Incoming - Cashier Incoming:** Proses administrasi dan pembayaran penyerahan cargo incoming.

### Prioritas P1 (Penting untuk Kontrol, Monitoring, Validasi, dan Koreksi Data)
1. **Domestik Outgoing - Storage:** Alokasi lokasi penyimpanan cargo outgoing di gudang setelah proses timbang dan bayar.
2. **Domestik Outgoing - Delivery / Build-Up:** Pengelompokan cargo ke dalam pallet/kontainer berdasarkan penerbangan (Flight). Validasi pieces dan weight tidak boleh melebihi data timbang, cargo belum bayar tidak boleh masuk build-up outgoing.
3. **Domestik Outgoing & Incoming - Monitoring dan Void:** Halaman monitoring status cargo. Fitur Void dokumen sensitif (CWP, OR, DO) wajib menyertakan alasan penolakan/batal secara eksplisit.
4. **Domestik Incoming - Irregularities & Cargo Damage:** Pencatatan ketidaksesuaian jumlah atau kerusakan cargo saat proses breakdown (auto-generate Irregularities Number).
5. **Pendukung Umum - Role Access & Audit Trail:** Pembatasan akses berdasarkan peran operasional dan pencatatan audit trail otomatis (`eloquent-audit`) untuk setiap transaksi sensitif (Void, Perubahan berat, Perubahan flight, dll).

### Prioritas P2 (Pendukung, Enhancement, Dashboard, atau Reporting Tambahan)
1. **Domestik Outgoing - Offload:** Penanganan cargo yang batal berangkat atau diturunkan dari penerbangan.
2. **Pendukung Umum - Master Data:** Manajemen data customer, maskapai, flight, tarif, dan zonasi gudang.
3. **Pendukung Umum - Dashboard & Report:** Ringkasan eksekutif operasional harian, laporan volume timbang, laporan pendapatan kasir, dan performa utilisasi gudang.

## Aturan Larangan Keras (Utama)
1. Mengubah stack monolith dari Laravel versi terbaru + Blade + React JS (JavaScript murni).
2. Menggunakan TypeScript di frontend.
3. Membuat business logic operasional langsung di komponen UI (React/Blade).
4. Menulis business logic langsung di dalam Controller atau Model Eloquent (wajib menggunakan kelas Action).
5. Menggunakan nama file yang ambigu seperti data.js, helper.js, atau test.js tanpa konteks modul yang jelas.
6. Menghapus konfigurasi penting tanpa penjelasan.
7. Menaruh secret, token, password, atau credential di source code (wajib memakai `.env`).
8. Semua nomor dokumen transaksi operasional (CWP, OR, DO, Breakdown, Build-Up, Irregularities) wajib dibuat otomatis oleh sistem (Auto-generate).

## Output yang Diharapkan dari Codex / AI Agent
Setiap kali menyelesaikan task, AI Agent harus memberi ringkasan terstruktur:
1. **Apa yang dibuat/diubah:** Penjelasan fungsionalitas baru.
2. **File yang berubah:** Daftar lengkap file beserta path-nya.
3. **Alasan & Analisis Teknis:** Kaitkan keputusan implementasi dengan integrasi Action Pattern, FormRequest, DTO, Yajra Datatables JSON, atau Bootstrap 2 lokal.
4. **Cara Pengujian:** Perintah pengujian backend seperti `php artisan test` atau instruksi cek visual komponen UI.
5. **Catatan Penting:** Asumsi atau variabel `.env` tambahan jika ada.


## Bahasa dalam Kode & Dokumentasi
- **Bahasa Indonesia:** Digunakan untuk penulisan komentar penjelasan logika bisnis penting di dalam file kode, dokumentasi internal markdown, deskripsi domain bisnis logistik, pesan error/validasi untuk pengguna, serta seluruh label teks antarmuka (UI) agar mudah dipahami oleh operasional lokal.
- **Bahasa Inggris:** Digunakan terbatas pada aspek penamaan teknis, meliputi: nama variabel, nama fungsi/method, nama kelas, nama komponen React, nama file/folder, nama tabel atau kolom database, serta instruksi pesan commit Git.
