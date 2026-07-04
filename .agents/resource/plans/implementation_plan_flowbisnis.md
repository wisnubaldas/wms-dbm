# Update Flow-Bisnis — Implementation Plan

Update menyeluruh dokumen `.agents\resource\flow-bisnis` berdasarkan hasil analisis gap terbaru.

## Keputusan Flow Terkonfirmasi (2026-07-04)

- Import mewajibkan NOA berstatus `SENT` sebelum D/O diterbitkan.
- Export mewajibkan customs clear sebelum invoice/pembayaran diproses.
- `ON_HOLD`/`BAHANDEL` adalah status eksplisit yang memblokir transisi sampai release.
- Domestik incoming mewajibkan invoice terbit dan dibayar sebelum D/O diterbitkan.

## Scope Perubahan

### 1. `ddl_migration.md` — Refactor & Tambah Tabel

#### [MODIFY] Perbaikan tabel yang sudah ada (GAP-A)

**`business_partners`** — tambah kolom:
- `credit_limit DECIMAL(15,2) DEFAULT 0`
- `payment_type ENUM('CASH','CREDIT','DEPOSIT') DEFAULT 'CASH'`
- `address TEXT NULL`

**`cwp_headers`** — tambah kolom:
- `warehouse_id BIGINT FK → warehouses`
- `kind_of_goods_id VARCHAR(3) FK → kind_of_goods`
- `pallet_weight DECIMAL(12,2) DEFAULT 0`
- `actual_weight DECIMAL(12,2)` (= gross - pallet)
- `flight_date DATE NULL`
- `notes TEXT NULL`
- `created_by BIGINT NULL`

**`cwp_details`** — tambah kolom:
- `hawb_no VARCHAR(50) NULL`
- `length DECIMAL(8,2) NULL`
- `width DECIMAL(8,2) NULL`
- `height DECIMAL(8,2) NULL`
- `vol_weight DECIMAL(12,2) NULL`

**`invoices`** — refactor polymorphic:
- Ganti `cwp_header_id` → `billable_type VARCHAR(50)` + `billable_id BIGINT UNSIGNED`
- Tambah `cashier_id BIGINT NULL`
- Tambah `shift_id BIGINT FK → shifts`
- Tambah `payment_type ENUM('CASH','CREDIT','DEPOSIT','TRANSFER')`
- Tambah `billed_to_partner_id BIGINT FK → business_partners` (ubah customer tagihan)
- Tambah `notes TEXT NULL`
- Tambah `voided_by BIGINT NULL`
- Tambah `voided_at TIMESTAMP NULL`
- Tambah `void_reason TEXT NULL`

**`invoice_details`** — tambah kolom:
- `tariff_component_id BIGINT FK → tariff_components`
- `quantity DECIMAL(12,4) NOT NULL` (kg atau hari)
- `unit VARCHAR(20)` (KG, DAY, FLAT)
- `rate DECIMAL(15,4)` (rate yang dipakai saat invoice)

**`payments`** — tambah kolom:
- `payment_method ENUM(...)` update: tambah `CREDIT`, `VOUCHER`
- `received_by BIGINT NULL`
- `change_amount DECIMAL(15,2) DEFAULT 0`

**`incoming_breakdowns`** — tambah kolom:
- `breakdown_date DATE NOT NULL`
- `consignee_id BIGINT FK → business_partners`
- `storage_in_date DATE` (= breakdown_date)
- `kind_of_goods_id VARCHAR(3) FK → kind_of_goods`

**`delivery_orders`** — tambah kolom:
- `consignee_id BIGINT FK → business_partners`
- `invoice_id BIGINT FK → invoices`
- `issued_by BIGINT NULL`
- `issued_at TIMESTAMP NULL`
- `expired_at DATE NULL`

**`document_sequences`** — tambah kolom:
- `reset_period ENUM('DAILY','MONTHLY','YEARLY') DEFAULT 'DAILY'`
- `warehouse_id BIGINT NULL FK → warehouses`
- `last_reset_date DATE NULL`
- Ubah UNIQUE dari `document_type` → `(document_type, warehouse_id)`

---

#### [NEW] Tabel Baru yang Ditambahkan

**Section 7 — OPERASIONAL LANJUTAN:**

| Tabel | Fungsi |
|-------|--------|
| `storage_locations` | Master lokasi rak (Zone-Row-Slot) per warehouse |
| `cargo_storage_logs` | Riwayat perpindahan lokasi cargo di gudang |
| `irregularities` | Laporan shortlanded, over, missing, mislabeled |
| `cargo_holds` | Cargo hold/bahandel — history hold & release |
| `noa_headers` | Notice of Arrival header |
| `noa_send_logs` | Log pengiriman NOA (WhatsApp/Email) |
| `document_attachments` | Upload attachment (MAWB, SPPB, PEB, dll) |

**Section 8 — EKSPOR INTERNASIONAL:**

| Tabel | Fungsi |
|-------|--------|
| `export_bookings` | Booking MAWB/space cargo export |
| `export_acceptance_headers` | Header acceptance export (MAU) |
| `export_acceptance_details` | Detail HAWB per MAWB export |
| `export_cwp_dimensions` | Multi-dimensi koli per CWP export |

**Section 9 — CUSTOMS / KEPABEANAN:**

| Tabel | Fungsi |
|-------|--------|
| `sppb_records` | SPPB/SPBM — Surat Persetujuan Pengeluaran Barang |
| `peb_records` | PEB/PEN — Pemberitahuan Ekspor Barang |
| `pecah_pu_records` | Pecah Pemberitahuan Umum |

**Section 10 — BUILD-UP (Export):**

| Tabel | Fungsi |
|-------|--------|
| `uld_masters` | Master ULD (Unit Load Device) |
| `build_up_headers` | Header proses build-up per penerbangan |
| `build_up_details` | Detail MAWB yang masuk ke tiap ULD |

---

### 2. `state-machine-cargo.md` — [NEW]

Dokumen baru mendefinisikan:
- 4 alur state machine (DOM-OUT, DOM-IN, INTL-IMP, INTL-EXP)
- Tiap state: nama, deskripsi, prasyarat masuk
- Tiap transisi: event pemicu, role yang berwenang, aksi sistem
- Status yang bisa di-reverse (void/rollback)

### 3. `rbac-matrix.md` — [NEW]

Dokumen baru mendefinisikan:
- 10 role dan deskripsinya
- Matrix lengkap: role × modul × aksi (C/R/U/Void)
- Scope menu per role

### 4. `analisis-gap-flow-bisnis.md` — [MODIFY]

Update checklist status setelah semua gap di atas selesai.

---

## Verification Plan

- Validasi DDL: semua FK merujuk ke tabel yang sudah ada
- Pastikan seed data `document_sequences` menggunakan format `[PREFIX][DDMMYYYY][NNNNNN]`
- Pastikan tidak ada sintaks PostgreSQL (`COMMENT ON`, `SERIAL`, dll)

