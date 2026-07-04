# Analisis Gap — Dokumen `.agents\resource\flow-bisnis` WMS

> Dokumen ini mengevaluasi kesiapan dokumentasi sebelum implementasi sistem WMS dimulai.
> **Terakhir diperbarui:** 2026-07-01 (Revisi 3 — DDL lengkap 45 tabel)

---

## Bagian 1 — Referensi yang Sudah Ada

### 1.1 Dokumen Teknis & Bisnis

| File / Referensi | Cakupan | Status |
|------------------|---------|--------|
| `ddl_migration.md` | DDL Phase 1 MVP — **10 section, 45 tabel, seed data lengkap** | ✅ Lengkap (Revisi 3) |
| `WMS_Cargo_Phase1_MVP_Database_Documentation.md` | ERD ringkas, relasi tabel, overview Phase 1 | ✅ Referensi desain (gunakan DDL sebagai sumber kebenaran) |
| `user-story-backlog-import-export-mau.md` | 31 US Import + 31 US Export internasional (MAU), acceptance criteria lengkap | ✅ Lengkap |
| `user-story-gudang-domestik-incoming-outgoing.md` | User story Outgoing + Incoming domestik, acceptance criteria lengkap | ✅ Lengkap |
| `perhitungan-tarif-sewa-gudang.md` | Rumus CAW, komponen biaya, tier rate, panduan Action class | ✅ Tersedia — nilai aktual perlu konfirmasi operasional |
| `state-machine-cargo.md` | **[BARU]** Diagram transisi status 4 alur, role berwenang, prasyarat, aturan void | ✅ Lengkap |
| `rbac-matrix.md` | **[BARU]** Matrix 10 role × 18 modul, 52 permissions, seeder PHP, 3 Policy class | ✅ Lengkap |

### 1.2 Referensi Standar Kargo

| File / Referensi | Cakupan | Status |
|------------------|---------|--------|
| `CIMP-34thEdition2014.pdf` | Standar pesan EDI kargo (FFM, FWB, FHL) — IATA | ✅ Referensi |
| `manifest_fedex.pdf` | Contoh manifest FedEx — referensi format dokumen | ✅ Referensi |
| [CEISA 4.0 Portal User Manual](https://usermanualceisa40.gitbook.io/portal-ceisa40) | User manual kepabeanan Bea Cukai — SPPB, PEB, BC 11, Pecah PU | ✅ Referensi online |

> **MCP Server CEISA 4.0** — akses langsung tanpa browser:
> `https://usermanualceisa40.gitbook.io/portal-ceisa40/~gitbook/mcp`

### 1.3 Referensi Tampilan Aplikasi & SOP Operasional

> **WAJIB DIBACA** sebelum membuat halaman UI atau mengimplementasikan validasi bisnis.
> Semua file berada di folder `.agents\resource\flow-bisnis\manual-system-lama\`

| File | Cakupan | Digunakan Untuk |
|------|---------|-----------------|
| `WAREHOUS MANUAL.pdf` | Manual sistem warehouse lengkap — referensi utama tampilan & alur | Layout form, field, alur transaksi |
| `USER GUIDE PENGGUNAAN APLIKASI WAREHOUSE DOMESTIK.docx` | Panduan pemakaian aplikasi gudang domestik | Wireframe referensi Domestik Out/In |
| `USER GUIDE PENGGUNAAN APLIKASI WAREHOUSE INTERNATIONAL 2019.pdf` | Panduan pemakaian aplikasi gudang internasional | Wireframe referensi Import/Export MAU |
| `USER GUIDE PENGGUNAAN APLIKASI WAREHOUSE revisi.docx` | Revisi terbaru panduan penggunaan | Kolom & field terbaru di UI |
| `2015 Warehouse System.docx` | Dokumentasi sistem lama 2015 | Referensi proses bisnis historis |
| `SOP WAREHOUSE BGD.docx` | SOP operasional gudang bagasi & general | Validasi bisnis, edge case |
| `SOP WAREHOUSE Export.docx` | SOP operasional cargo export | State machine & validasi alur export |
| `SOP WAREHOUSE Import.docx` | SOP operasional cargo import | State machine & validasi alur import |

**Aturan Penggunaan Referensi `manual-system-lama`:**
1. Sebelum membuat halaman/form baru, baca user guide yang relevan untuk memahami field apa saja yang diperlukan
2. Sebelum mengimplementasikan validasi atau workflow, baca SOP yang relevan untuk memahami edge case
3. State machine status cargo dan alur operasional mengacu ke SOP — bukan diasumsikan sendiri
4. Jika ada perbedaan antara SOP dan user story, user story yang lebih baru menjadi acuan utama; SOP sebagai konteks tambahan

### 1.4 Referensi HS Code Barang

> Folder `.agents\resource\flow-bisnis\hscode\` berisi **96 chapter PDF** tarif bea masuk & HS Code Indonesia.

| Konten | Isi |
|--------|-----|
| `chapter-01` s.d. `chapter-97` | Buku Tarif Bea Masuk Indonesia (BTKI) per chapter HS Code |
| Format nama file | `[hash]-chapter-[nomor].pdf` |

**Cara Penggunaan HS Code:**
- HS Code (Harmonized System Code) digunakan pada dokumen kepabeanan: PEB, BC 11, manifest internasional
- Sistem WMS tidak perlu mengimpor semua HS Code — cukup tersedia **field input manual** HS Code pada form kepabeanan
- Untuk **validasi format**, HS Code standar internasional terdiri dari 6 digit (contoh: `8471.30`) — Indonesia menggunakan 8–10 digit (contoh: `8471.30.10`)
- Referensi chapter dapat diakses jika perlu memverifikasi kode yang diinput user

---

## Bagian 2 — Evaluasi Kesiapan Coding

### ✅ SIAP CODING — DDL & user story sudah cukup

| Modul | DDL | User Story | Catatan |
|-------|-----|-----------|-------|
| Master Data (Partners, Airlines, Airports, Warehouses) | ✅ | ✅ | Langsung bisa migration |
| Master Kind of Goods (12 kategori + seed) | ✅ | ✅ | DDL + seed data lengkap |
| Storage Locations (rak gudang) | ✅ | ✅ | Format A-01-01 |
| Tariff Master (groups, components, rates, agreements) | ✅ | ✅ | Seed data + nilai default sudah ada |
| Shift Kerja (3 shift + seed) | ✅ | ✅ | Dikonfirmasi: 07-15 / 15-23 / 23-07 |
| CWP/BTB Outgoing — Acceptance & Timbang | ✅ | ✅ | Kolom baru sudah ditambahkan |
| Billing Domestik Outgoing (Invoice, Payment) | ✅ | ✅ | Polymorphic FK sudah diimplementasikan |
| Domestik Incoming — Breakdown s.d. POD | ✅ | ✅ | breakdown_date, consignee_id sudah ada |
| Export Internasional — Acceptance & Booking | ✅ | ✅ | Section 8 DDL sudah ada |
| Operasional (Irregularity, NOA, Cargo Hold) | ✅ | ✅ | Section 7 DDL sudah ada |
| Customs Import (SPPB, Pecah PU) | ✅ | ✅ | Section 9 DDL sudah ada |
| Customs Export (PEB) | ✅ | ✅ | Section 9 DDL sudah ada |
| Build-Up Export (ULD, Build-Up) | ✅ | ✅ | Section 10 DDL sudah ada |
| State Machine Status Cargo | ✅ | ✅ | `state-machine-cargo.md` sudah ada |
| RBAC & Laravel Policy | ✅ | ✅ | `rbac-matrix.md` + seeder PHP sudah ada |
| Document Numbering Generator | ✅ | ✅ | Format [PREFIX][DDMMYYYY][NNNNNN] — seed ada |

### ⚠️ MASIH PERLU KONFIRMASI OPERASIONAL

| Item | Status | Catatan |
|------|--------|---------|
| Nilai tarif aktual (Rp/kg, Rp/hari, flat) | ⚠️ Nilai contoh | Konfirmasi ke manajemen |
| Free storage days aktual | ⚠️ Default: 1/2/1/3 hari | Konfirmasi ke operasional |
| Struktur rak fisik (zona, row, slot) | ⚠️ Perlu survei gudang | Berapa total zona, row, slot? |
| Credit limit per partner | ⚠️ Default 0 | Isi saat input master data |
| Void invoice setelah bayar | ⚠️ Perlu konfirmasi | finance+admin saja atau supervisor juga? |
| Permission DG/Perishable handling | ⚠️ Belum ditentukan | Perlu permission khusus atau tidak? |
| Closing finance harian — scope | ⚠️ Belum didefinisikan | finance saja atau supervisor juga? |

### ❌ BELUM BISA CODING (tabel ada, tapi fitur butuh spesifikasi lanjutan)

| Fitur | Yang Kurang |
|-------|-------------|
| Template cetak dokumen (CWP, Invoice, DO, dll) | Layout field belum didefinisikan — lihat manual-system-lama |
| Integrasi timbangan otomatis | Protokol belum dikonfirmasi (RS232/TCP/HTTP?) |
| WhatsApp/Email NOA | Provider gateway belum dipilih |
| Upload manifest Excel | Format kolom Excel belum didefinisikan |
| EDI FFM/FWB/FHL | Phase R3 — gunakan CIMP PDF referensi |

---

## Bagian 3 — Gap Dokumen yang Perlu Dilengkapi

### 🔴 Prioritas 1 — BLOCKING (harus ada sebelum coding dimulai)

---

#### GAP-A: Perbaikan Kolom DDL yang Hilang

**File:** `ddl_migration.md`
**Status:** ❌ Perlu update sebelum migration dijalankan

- [ ] Tambah `pallet_weight`, `actual_weight`, `cargo_type`, `flight_date`, `notes` ke `cwp_headers`
- [ ] Tambah `tariff_component_id` (FK) dan `quantity`, `unit` ke `invoice_details`
- [ ] Refactor `invoices` — tambah `billable_type` + `billable_id` (polymorphic) agar support semua modul
- [ ] Tambah `breakdown_date`, `consignee_id` ke `incoming_breakdowns`
- [ ] Tambah `consignee_id`, `issued_by`, `issued_at`, `expired_at`, `invoice_id` ke `delivery_orders`
- [ ] Tambah `credit_limit` ke `business_partners`

---

#### GAP-B: DDL Tabel Lanjutan yang Belum Ada

**File:** `ddl_migration.md`
**Status:** ❌ Belum ada, perlu ditambahkan per prioritas

| Tabel | Prioritas | Dibutuhkan Untuk |
|-------|-----------|-----------------|
| `irregularities` | P0 | Semua laporan shortlanded, over, missing |
| `noa_headers` + `noa_send_logs` | P0 | NOA import (IMP-016, IMP-017) |
| `document_attachments` | P0 | Upload MAWB, SPPB, PEB, HAWB |
| `export_acceptance_headers` / `_details` | P0 | Export internasional (EXP-002) |
| `sppb_records` | P0 | Customs clearance import (IMP-020) |
| `cargo_holds` | P1 | Bahandel (IMP-031) |
| `uld_masters` | P1 | Build-up (EXP-019) |
| `build_up_headers` / `_details` | P1 | Proses build-up (EXP-019–EXP-022) |
| `peb_records` | P1 | Customs export (EXP-010) |
| `pecah_pu_records` | P1 | Pecah PU (IMP-019) |
| `cargo_damage_reports` | P1 | Laporan kerusakan cargo |
| `booking_statuses` | P2 | Booking MAWB (EXP-001) |
| `notifications` | P2 | Alert sistem |
| `incoming_checklist_docs` | P2 | Checklist dokumen MAWB (IMP-018) |

---

#### GAP-C: State Machine Diagram Status Cargo

**File:** `state-machine-cargo.md`
**Status:** ✅ Tersedia — empat keputusan flow bisnis telah dikonfirmasi pada 2026-07-04
**Referensi:** Baca `SOP WAREHOUSE Import.docx`, `SOP WAREHOUSE Export.docx`, `SOP WAREHOUSE BGD.docx` di folder `manual-system-lama\`

```
Alur 1 — Domestik Outgoing:
  DRAFT → WEIGHED → PAID → STORED → BUILT_UP → [DISPATCHED]
  Void: dari DRAFT / WEIGHED saja (sebelum dibayar)

Alur 2 — Domestik Incoming:
  ARRIVED → BREAKDOWN → STORED → INVOICED → PAID → DO_ISSUED → DELIVERED
  Abnormal: SHORTLANDED (dari ARRIVED), DAMAGED (dari BREAKDOWN)

Alur 3 — Import Internasional:
  SCHEDULED → ARRIVED → MANIFESTED → BREAKDOWN → STORED
  → NOA_SENT → DO_ISSUED → CUSTOMS_WAITING → CUSTOMS_CLEARED
  → INVOICED → PAID → RELEASED

Alur 4 — Export Internasional:
  ACCEPTED → WEIGHED → CUSTOMS_WAITING → CUSTOMS_CLEARED
  → PAID → STORED → BUILT_UP → MANIFEST_FINAL → HANDED_OVER
```

Untuk tiap alur, definisikan: prasyarat transisi, role yang berwenang, dan kondisi reverse/void.

`ON_HOLD` dan `BAHANDEL` adalah status eksplisit lintas alur. Keduanya menyimpan status sebelumnya dan memblokir seluruh transisi operasional sampai dilepas oleh role berwenang.

---

#### GAP-D: Format Nomor Dokumen (DIKONFIRMASI)

**Status:** ✅ Format sudah dikonfirmasi

Format yang digunakan:

```
[PREFIX][DDMMYYYY][NNNNNN]   — 6 digit nomor urut tanpa pemisah

Contoh:
  CWP01072026000001   → CWP / tgl 01-07-2026 / no urut 000001
  INV01072026000001   → Invoice
  DO-01072026000001   → Delivery Order
  BRK01072026000001   → Breakdown
  BUP01072026000001   → Build-Up
  IRR01072026000001   → Irregularity Report
  NOA01072026000001   → Notice of Arrival
  CDR01072026000001   → Cargo Damage Report
```

**Ketentuan sequence:**
- Nomor urut **reset setiap hari** (bukan per bulan / per tahun)
- Scope sequence: **per warehouse** jika multi-warehouse, **global** jika single warehouse
- Tabel `document_sequences` perlu kolom `reset_period ENUM('DAILY','MONTHLY','YEARLY')` dan `warehouse_id` (nullable)

**Yang perlu diperbarui di `ddl_migration.md`:**
- Tambah kolom `reset_period` ke `document_sequences`
- Tambah kolom `warehouse_id` (nullable FK) ke `document_sequences`

---

### 🟡 Prioritas 2 — PENTING (buat seiring development)

---

#### GAP-E: Master Data yang Perlu Dikonfirmasi

**Status:** ⚠️ Sebagian sudah ada di DDL — nilai seed data perlu diisi

**kind_of_goods** — ✅ DDL sudah ada di `ddl_migration.md`

Kategori kargo standar yang perlu terseed:

| Kode (SHC) | Nama Kategori | Tipe | Lokasi Penyimpanan |
|-----------|--------------|------|-------------------|
| `GEN` | General Cargo | General | Gudang umum |
| `DGR` | Dangerous Goods | DG | Area khusus DG |
| `PER` | Perishable | Special | Cold storage / area berpendingin |
| `AVI` | Live Animals | Special | Kandang / area ventilasi |
| `HUM` | Human Remains | Special | Area khusus / isolasi |
| `VAL` | Valuable Cargo | Special | Strong room / brankas |
| `OHG` | Oversize / Heavy | Oversize | Area lantai khusus |
| `DIP` | Diplomatic Cargo | Special | Area prioritas |
| `MAG` | Magnetized Cargo | DG | Jauh dari pesawat / area khusus |
| `RRW` | Radioactive | DG | Area khusus radiasi |

**Struktur Rak Storage (Lokasi Gudang)** — format kode lokasi:

```
Format : [ZONE]-[ROW]-[SLOT]
Contoh : A-01-01

Zona   : A, B, C, D, E (area gudang — bisa per lantai/blok)
Row    : 01–20 (nomor baris rak)
Slot   : 01–10 (nomor slot/kolom dalam satu baris)

Contoh implementasi rak gudang:
  A-01-01  →  Zona A, Baris 1, Slot 1  (General Cargo — area depan)
  A-01-02  →  Zona A, Baris 1, Slot 2
  B-05-03  →  Zona B, Baris 5, Slot 3
  C-10-01  →  Zona C, Baris 10, Slot 1 (area khusus DG)
  D-01-01  →  Zona D (cold storage — Perishable)
  E-01-01  →  Zona E (strong room — Valuable)

Konfirmasi ke operasional: berapa total zona, row per zona, dan slot per row?
```

**Shift Kerja** — ✅ DIKONFIRMASI

| Shift | Nama | Jam Mulai | Jam Selesai | Keterangan |
|-------|------|-----------|------------|------------|
| 1 | Shift Pagi | 07:00 | 15:00 | Reguler |
| 2 | Shift Sore | 15:00 | 23:00 | Reguler |
| 3 | Shift Malam | 23:00 | 07:00 | Overnight (melewati tengah malam) |

> Seed data shift sudah ada di `ddl_migration.md` Section 6 — sesuai dengan konfirmasi ini.

**Metode Pembayaran** — ✅ DIKONFIRMASI (standar)

| Kode | Nama | Keterangan |
|------|------|------------|
| `CASH` | Tunai | Bayar di kasir — nominal harus ≥ total invoice |
| `TRANSFER` | Transfer Bank | Bukti transfer wajib dilampirkan sebelum cargo dilepas |
| `DEPOSIT` | Saldo Deposit | Dipotong dari saldo deposit partner; saldo harus mencukupi |
| `CREDIT` | Kredit / Piutang | Bayar tempo; perlu approval supervisor; ada credit limit di `business_partners` |
| `VOUCHER` | Voucher / Promo | Opsional — jika ada program diskon operasional |

> Metode `TRANSFER` dan `VOUCHER` perlu dikonfirmasi apakah aktif di Phase 1.

---

#### GAP-F: Nilai Tarif Aktual

**File:** `perhitungan-tarif-sewa-gudang.md`
**Status:** ⚠️ Nilai masih "contoh" — perlu konfirmasi operasional/manajemen

Yang perlu diisi:
- Rate aktual per komponen (Rp/kg, Rp/hari, flat) untuk 4 alur gudang
- Free storage days aktual (default saat ini: 1, 2, 1, 3 hari)
- Minimum charge aktual per komponen
- Daftar partner bisnis yang memiliki agreement rate khusus

---

#### GAP-G: Matrix RBAC Lengkap

**File:** Belum ada dokumen formal — perlu dibuat `rbac-matrix.md`
**Status:** ⚠️ Belum ada — BLOCKING untuk implementasi Laravel Policy

10 role: `admin`, `supervisor`, `acceptance_checker`, `storage_checker`, `document_staff`, `cashier`, `delivery_checker`, `movement_control`, `edi_operator`, `finance`

Draft matrix (perlu dikonfirmasi per modul):

| Role | Master | CWP | Invoice | DO | Build-Up | Laporan | Void |
|------|--------|-----|---------|----|----------|---------|------|
| `admin` | CRUD | CRUD | CRUD | CRUD | CRUD | CRUD | ✅ |
| `supervisor` | R | RU | RU | RU | RU | CRUD | ✅ |
| `acceptance_checker` | R | CRU | R | R | — | R | ❌ |
| `cashier` | R | R | CRU | R | — | R | Supervisor |
| `storage_checker` | R | R | R | R | CRU | R | ❌ |
| `delivery_checker` | R | R | R | CRU | — | R | ❌ |
| `document_staff` | R | R | R | R | R | R | ❌ |
| `movement_control` | R | R | R | R | R | CRUD | ❌ |
| `edi_operator` | R | R | R | R | R | R | ❌ |
| `finance` | R | R | RU | R | R | CRUD | ✅ |

---

#### GAP-H: SOP Edge Case Operasional

**File:** Baca `SOP WAREHOUSE Import.docx`, `SOP WAREHOUSE Export.docx`, `SOP WAREHOUSE BGD.docx`
**Status:** ⚠️ SOP tersedia di `manual-system-lama\` — perlu diekstrak ke aturan validasi sistem

| Kondisi Edge Case | SOP Referensi | Perlu Diimplementasikan Di |
|-------------------|--------------|---------------------------|
| Cargo Shortlanded | SOP Import | `irregularities` table, Action class |
| Partial Breakdown | SOP Import | `incoming_breakdowns` status handling |
| Cargo Hold/Bahandel | SOP Import | `cargo_holds` table, validasi release |
| Refund/Pembatalan setelah payment | SOP BGD | Invoice void + payment reversal workflow |
| Selisih timbangan | SOP BGD | CWP correction window & approval |
| Void setelah closing finance | SOP BGD | Finance approval workflow |
| Rush handling (PER/AVI/HUM) | SOP BGD | Priority flag di `cwp_headers` |
| Cargo DG — prosedur khusus | SOP Export | Validasi kind_of_goods = DGR |

---

### 🟢 Prioritas 3 — Nice to Have

---

#### GAP-I: Template Layout Cetak Dokumen

**Referensi:** Lihat di `manual-system-lama\WAREHOUS MANUAL.pdf` dan `USER GUIDE PENGGUNAAN APLIKASI WAREHOUSE revisi.docx`

Dokumen cetak yang perlu dibuat template-nya:
- CWP/BTB — form timbang outgoing
- Invoice / Official Receipt (OR)
- Delivery Order
- Proof of Delivery
- Manifest Export
- Irregularity Report
- Breakdown Report

#### GAP-J: Spesifikasi Integrasi Eksternal

| Integrasi | User Story | Yang Perlu Dikonfirmasi |
|-----------|-----------|------------------------|
| Timbangan otomatis | OUT-002 | Protokol: RS232/TCP/HTTP? Format data output? Merk/model timbangan? |
| Upload manifest Excel | IMP-003, EXP-003 | Kolom & format file Excel yang diterima sistem |
| WhatsApp/Email NOA | IMP-017 | Template pesan, provider gateway (Twilio/Wablas/dll) |
| EDI FFM/FWB/FHL | IMP-004, EXP-029 | Format CIMP 34th Edition (sudah ada PDF referensi) |
| CEISA/TPS | Fase R3 | Gunakan MCP Server CEISA 4.0 sebagai referensi |

---

## Bagian 4 — Ringkasan Checklist & Urutan Kerja

```
STATUS DOKUMEN SAAT INI:

✅ SUDAH LENGKAP & SIAP CODING:
  ├── User Story Domestik & Internasional       — lengkap + acceptance criteria
  ├── DDL Phase 1 s.d. Phase 2 (45 tabel)      — Section 1-10, seed data
  ├── kind_of_goods DDL + 12 seed kategori      — sudah ada di ddl_migration.md
  ├── storage_locations DDL                     — format A-01-01
  ├── Tariff Master DDL + seed + rumus          — lengkap + Action class guide
  ├── Shift kerja 3 shift                       — seed data sudah ada
  ├── Format nomor dokumen                     — [PREFIX][DDMMYYYY][NNNNNN], seed ada
  ├── Metode pembayaran                        — CASH/TRANSFER/DEPOSIT/CREDIT/VOUCHER
  ├── State Machine Cargo (4 alur)              — state-machine-cargo.md
  ├── RBAC Matrix (10 role × 18 modul)          — rbac-matrix.md + seeder PHP
  ├── Referensi tampilan & SOP                  — tersedia di folder manual-system-lama
  └── Referensi HS Code                         — 96 chapter PDF di folder hscode

⚠️  PERLU KONFIRMASI OPERASIONAL:
  ├── Nilai tarif aktual (saat ini nilai contoh)
  ├── Free storage days aktual
  ├── Struktur rak fisik (total zona/row/slot)
  └── Beberapa aturan RBAC edge case (void setelah bayar, closing scope)

❌ FITUR BUTUH SPESIFIKASI LANJUTAN:
  ├── Template cetak dokumen (layout field)
  ├── Integrasi timbangan (protokol hardware)
  ├── Gateway WhatsApp/Email NOA
  └── Format Excel upload manifest
```

```
URUTAN KERJA YANG DIREKOMENDASIKAN:


> **3 Dokumen paling kritis untuk dibuat SEKARANG:**
> 1. **Perbaikan `ddl_migration.md`** — fix kolom + tambah DDL tabel P0
> 2. **`state-machine-cargo.md`** — baca SOP dulu dari `manual-system-lama\`
> 3. **`rbac-matrix.md`** — mapping lengkap 10 role vs semua modul

