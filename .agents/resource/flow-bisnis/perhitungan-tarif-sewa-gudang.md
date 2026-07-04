# Ketentuan & Perhitungan Tarif Sewa Gudang — WMS Cargo

> **Tipe Dokumen:** Business Rule & Tariff Specification
> **Berlaku untuk:** Gudang Domestik & Gudang Internasional (MAU)
> **Referensi User Story:** OUT-003, OUT-007, IMP-024, IMP-025, EXP-013, EXP-014, INC-016
> **Referensi DDL:** `ddl_migration.md` — Section 6 (Tariff Master)
> **Terakhir diperbarui:** 2026-07-01

---

## 1. Definisi & Terminologi

| Istilah | Definisi |
|---------|----------|
| **Gross Weight** | Berat kotor total cargo termasuk pallet/kemasan |
| **Pallet Weight (Tare)** | Berat pallet / kemasan yang dikurangi dari gross weight |
| **Actual Weight (ACT-W)** | Berat bersih = Gross Weight − Pallet Weight |
| **Volume Weight (Vol-W)** | Berat berdasarkan dimensi fisik cargo |
| **Chargeable Weight (CAW / CW)** | Berat yang dikenai biaya = MAX(ACT-W, Vol-W) |
| **Free Storage Period** | Periode bebas biaya sewa gudang setelah cargo masuk |
| **Storage Days** | Jumlah hari cargo berada di gudang (termasuk hari masuk, tidak termasuk hari keluar) |
| **CWP / BTB** | Cargo Weighing Proof / Bukti Timbang Barang — dokumen hasil penimbangan |
| **OR / COR** | Official Receipt / Cash Official Receipt — kwitansi pembayaran |
| **SMU / MAWB / HAWB** | Surat Muatan Udara / Master Air Waybill / House Air Waybill |
| **Standard Rate** | Tarif dasar yang berlaku untuk semua partner tanpa agreement khusus |
| **Agreement Rate** | Tarif override khusus per partner bisnis berdasarkan perjanjian |

---

## 2. Rumus Chargeable Weight (CAW)

### 2.1 Rumus Dasar

```
ACT-W (kg)  = Gross Weight (kg) − Pallet Weight (kg)
Vol-W  (kg) = [ Σ (panjang × lebar × tinggi) per koli ] ÷ 6.000
CAW    (kg) = MAX(ACT-W, Vol-W)  ← dibulatkan ke atas per Master AWB
```

### 2.2 Volume Factor

| Jenis Gudang | Volume Factor | Standar |
|-------------|--------------|---------|
| Domestik (udara) | **6.000 cm³/kg** | Standar IATA Air Cargo |
| Internasional (udara) | **6.000 cm³/kg** | Standar IATA Air Cargo |

> **Catatan:** Faktor 6.000 cm³/kg berlaku seragam untuk semua airline dan rute.
> Partner bisnis tertentu dapat memiliki rate yang berbeda melalui mekanisme `tariff_agreements`,
> namun faktor volume weight tetap 6.000 cm³/kg.

### 2.3 Multi-Dimensi (Beda Ukuran per Koli)

Jika satu MAWB/HAWB memiliki koli dengan ukuran berbeda:

```
Vol-W = ( (p₁×l₁×t₁ × qty₁) + (p₂×l₂×t₂ × qty₂) + ... ) ÷ 6.000
```

**Contoh perhitungan:**

```
Koli 1: 50×40×30 cm × 3 koli = 180.000 cm³
Koli 2: 60×50×40 cm × 2 koli = 240.000 cm³
Total Volume                  = 420.000 cm³

Vol-W = 420.000 ÷ 6.000 = 70,00 kg
ACT-W = 65,00 kg (timbangan)

CAW   = MAX(65,00 ; 70,00) = 70,00 kg  ← dasar tarif
```

### 2.4 Aturan Pembulatan CAW

- Pembulatan dilakukan **per Master AWB (MAWB)** — setelah semua dimensi HAWB/koli dijumlahkan
- Pembulatan ke atas ke kelipatan **0,5 kg** terdekat

```
Contoh:
  70,00 kg → 70,00 kg  (sudah pas)
  70,10 kg → 70,50 kg  (naik ke 0,5 berikutnya)
  70,51 kg → 71,00 kg  (naik ke 1,0 berikutnya)
  70,50 kg → 70,50 kg  (sudah pas)
```

> **Implementasi:** Pembulatan dilakukan setelah semua volume koli dalam satu MAWB
> dijumlahkan, **bukan** dibulatkan per koli terlebih dahulu.

---

## 3. Komponen Biaya (Charge Items)

### 3.1 Gudang Domestik — Outgoing

Biaya ditagihkan saat pembuatan OR/Invoice berdasarkan CWP.

| Kode | Nama Biaya | Basis | Keterangan |
|------|-----------|-------|------------|
| `CARGO_CHARGE` | Biaya Cargo / Sewa Gudang | PER_KG | rate × CAW |
| `HANDLING` | Biaya Handling | PER_KG | rate × CAW |
| `ADMIN` | Biaya Administrasi | FLAT | Nominal tetap per CWP |
| `STORAGE` | Biaya Storage Harian | PER_KG_PER_DAY | Hanya jika melebihi free period |

**Tarif Standar (Default Rate) — Domestik Outgoing:**

| Komponen | Rate Standar | Satuan | Min Charge | Free Days |
|----------|-------------|--------|------------|-----------|
| Cargo Charge | Rp 350 | /kg CAW | Rp 10.000 | — |
| Handling | Rp 150 | /kg CAW | Rp 5.000 | — |
| Administrasi | Rp 15.000 | flat/CWP | — | — |
| Storage | Rp 250 | /kg/hari | Rp 5.000 | 1 hari |

**Contoh invoice Domestik Outgoing — Rate Standar:**

```
MAWB   : 001-12345678  |  Shipper: PT. Maju Jaya
CAW    : 50,00 kg      |  Storage: 0 hari (langsung terbang)

Cargo Charge  = 50 × Rp 350         = Rp  17.500
Handling      = 50 × Rp 150         = Rp   7.500
Administrasi  =       Rp 15.000     = Rp  15.000
Storage       = 0 hari (free)       = Rp       0
                                    ─────────────
Total Invoice                       = Rp  40.000
```

---

### 3.2 Gudang Domestik — Incoming

Biaya ditagihkan saat release cargo berdasarkan BTB/DO Incoming.

| Kode | Nama Biaya | Basis | Keterangan |
|------|-----------|-------|------------|
| `STORAGE` | Biaya Sewa Gudang | PER_KG_PER_DAY | Dari tanggal breakdown s.d. tanggal release |
| `HANDLING` | Biaya Handling | PER_KG | rate × berat MAWB |
| `ADMIN` | Biaya Administrasi | FLAT | Nominal tetap per DO |

**Tarif Standar (Default Rate) — Domestik Incoming:**

| Komponen | Rate Standar | Satuan | Min Charge | Free Days |
|----------|-------------|--------|------------|-----------|
| Storage | Rp 200 | /kg/hari | Rp 5.000 | 2 hari |
| Handling | Rp 150 | /kg | Rp 5.000 | — |
| Administrasi | Rp 15.000 | flat/DO | — | — |

**Contoh invoice Domestik Incoming — Rate Standar:**

```
MAWB   : 002-87654321  |  Consignee: PT. Serba Ada
Berat  : 100 kg        |  Storage: 4 hari (free 2 hari → tagih 2 hari)

Storage      = 100 × 2 × Rp 200     = Rp  40.000
Handling     = 100 × Rp 150         = Rp  15.000
Administrasi =       Rp 15.000      = Rp  15.000
                                    ─────────────
Total Invoice                       = Rp  70.000
```

---

### 3.3 Gudang Internasional — Export (MAU)

Biaya ditagihkan saat pembuatan invoice berdasarkan CWP/BTB export.

| Kode | Nama Biaya | Basis | Keterangan |
|------|-----------|-------|------------|
| `CARGO_CHARGE` | Biaya Cargo Export | PER_KG | rate × CAW |
| `HANDLING` | Biaya Handling Export | PER_KG | rate × CAW |
| `ADMIN` | Biaya Administrasi | FLAT | Nominal tetap per MAWB |
| `STORAGE` | Biaya Storage Export | PER_KG_PER_DAY | Jika melebihi free period |

**Tarif Standar (Default Rate) — Internasional Export:**

| Komponen | Rate Standar | Satuan | Min Charge | Free Days |
|----------|-------------|--------|------------|-----------|
| Cargo Charge | Rp 500 | /kg CAW | Rp 15.000 | — |
| Handling | Rp 200 | /kg CAW | Rp 10.000 | — |
| Administrasi | Rp 25.000 | flat/MAWB | — | — |
| Storage | Rp 300 | /kg/hari | Rp 10.000 | 1 hari |

**Contoh invoice Export Internasional — Rate Standar:**

```
MAWB   : GA-12345678   |  Shipper: CV. Indo Export
CAW    : 75,00 kg      |  Storage: 1 hari (= free period, tidak tagih)

Cargo Charge  = 75 × Rp 500        = Rp  37.500
Handling      = 75 × Rp 200        = Rp  15.000
Administrasi  =      Rp 25.000     = Rp  25.000
Storage       = 0 hari (free)      = Rp       0
                                   ─────────────
Total Invoice                      = Rp  77.500
```

---

### 3.4 Gudang Internasional — Import (MAU)

Biaya ditagihkan saat pembuatan invoice berdasarkan MAWB/DO Import.

| Kode | Nama Biaya | Basis | Keterangan |
|------|-----------|-------|------------|
| `STORAGE` | Biaya Sewa Gudang Import | PER_KG_PER_DAY | Dari tanggal breakdown s.d. tanggal DO |
| `HANDLING` | Biaya Handling Import | PER_KG | rate × berat MAWB |
| `ADMIN` | Biaya Administrasi | FLAT | Nominal tetap per MAWB |

**Tarif Standar (Default Rate) — Internasional Import:**

| Komponen | Rate Standar | Satuan | Min Charge | Free Days |
|----------|-------------|--------|------------|-----------|
| Storage | Rp 300 | /kg/hari | Rp 10.000 | 3 hari |
| Handling | Rp 200 | /kg | Rp 10.000 | — |
| Administrasi | Rp 25.000 | flat/MAWB | — | — |

**Contoh invoice Import Internasional — Rate Standar:**

```
MAWB   : SQ-98765432   |  Consignee: PT. Import Sejahtera
Berat  : 200 kg        |  Storage: 7 hari (free 3 hari → tagih 4 hari)

Storage      = 200 × 4 × Rp 300    = Rp 240.000
Handling     = 200 × Rp 200        = Rp  40.000
Administrasi =       Rp 25.000     = Rp  25.000
                                   ─────────────
Total Invoice                      = Rp 305.000
```

---

## 4. Ketentuan Periode Bebas Sewa (Free Storage Period)

### 4.1 Aturan Umum

```
Free Storage Period = N hari kalender sejak tanggal cargo masuk gudang
Storage Mulai Ditagih = Hari ke-(N+1) dan seterusnya
Storage Days (ditagih) = Tanggal Release − Tanggal Masuk − Free Period
```

**Nilai Free Storage Period (Default):**

| Jenis Gudang | Free Period | Mulai Hitung | Keterangan |
|-------------|------------|-------------|------------|
| Domestik Outgoing | **1 hari** | Tanggal CWP/acceptance | Cargo langsung terbang hari itu |
| Domestik Incoming | **2 hari** | Tanggal breakdown | Toleransi pengambilan 2 hari |
| Internasional Export | **1 hari** | Tanggal CWP/BTB | Proses customs biasanya 1 hari |
| Internasional Import | **3 hari** | Tanggal breakdown | Toleransi customs clearance |

### 4.2 Aturan Penghitungan Hari

| Aturan | Ketentuan |
|--------|-----------|
| Hari masuk | **Dihitung** sebagai hari pertama |
| Hari keluar | **Tidak dihitung** (cargo sudah keluar) |
| Hari libur nasional | **Tetap dihitung** — hari kalender, bukan hari kerja |
| Partial day | Dihitung satu hari penuh |

### 4.3 Contoh Perhitungan Storage Charge

```
Skenario Import: Cargo masuk tanggal 1 Juli, keluar tanggal 8 Juli
Free period  : 3 hari
Berat        : 200 kg
Tarif storage: Rp 300/kg/hari

Storage days total  = 8 − 1 = 7 hari
Storage days ditagih = 7 − 3 = 4 hari
Storage charge       = 200 × 4 × Rp 300 = Rp 240.000

Catatan: Tanggal 4 Juli adalah hari libur nasional → tetap ditagih (hari kalender)
```

---

## 5. Aturan Minimum Charge

Minimum charge berlaku untuk memastikan tiap transaksi memiliki nilai biaya minimal.

| Komponen | Min Charge Domestik | Min Charge Internasional | Berlaku Jika |
|----------|--------------------|--------------------------|-|
| Cargo Charge | Rp 10.000 | Rp 15.000 | CAW ≤ 28 kg |
| Handling | Rp 5.000 | Rp 10.000 | CAW ≤ 33 kg |
| Storage | Rp 5.000 | Rp 10.000 | Storage days > 0 |
| Administrasi | — (flat) | — (flat) | Selalu ditagih |

**Logika minimum charge:**

```
Biaya komponen = MAX(rate × basis_hitung, minimum_charge)
```

**Contoh:**

```
Cargo export, CAW = 10 kg, tarif Rp 500/kg:
Hitung normal  = 10 × Rp 500 = Rp 5.000
Min charge     = Rp 15.000

Hasil          = MAX(5.000, 15.000) = Rp 15.000  ← minimum charge berlaku
```

---

## 6. Tarif Khusus per Partner Bisnis (Agreement Rate)

Setiap partner bisnis **dapat memiliki rate yang berbeda** dari tarif standar melalui mekanisme agreement. Sistem akan selalu mengecek agreement aktif terlebih dahulu sebelum menggunakan tarif standar.

### 6.1 Tipe Pembayaran

| Tipe | Keterangan | Syarat |
|------|-----------|--------|
| `CASH` | Bayar tunai di kasir sebelum cargo keluar | Tidak ada kredit |
| `CREDIT` | Pembayaran ditangguhkan (tempo) | Perlu approval supervisor, ada credit limit |
| `DEPOSIT` | Dipotong dari saldo deposit yang sudah disetor | Saldo deposit harus ≥ total invoice |

### 6.2 Contoh Tier Rate per Partner

Berikut contoh struktur rate untuk 3 tipe partner (nilai contoh — isi aktual dari manajemen):

**Domestik Outgoing — Perbandingan Rate:**

| Komponen | Standard Rate | Partner Credit A | Partner VIP B | Partner Agreement C |
|----------|:-------------|:----------------|:-------------|:-------------------|
| Cargo Charge | Rp 350/kg | Rp 330/kg | Rp 300/kg | Rp 280/kg |
| Handling | Rp 150/kg | Rp 140/kg | Rp 125/kg | Rp 110/kg |
| Administrasi | Rp 15.000 | Rp 15.000 | Rp 10.000 | Rp 10.000 |
| Storage | Rp 250/kg/hr | Rp 250/kg/hr | Rp 200/kg/hr | Rp 175/kg/hr |
| Free Days | 1 hari | 1 hari | 2 hari | 3 hari |
| Tipe Bayar | CASH | CREDIT | CREDIT | DEPOSIT |

**Internasional Import — Perbandingan Rate:**

| Komponen | Standard Rate | Freight Forwarder A | PPJK B | BUMN C |
|----------|:-------------|:--------------------|:-------|:-------|
| Storage | Rp 300/kg/hr | Rp 275/kg/hr | Rp 250/kg/hr | Rp 200/kg/hr |
| Handling | Rp 200/kg | Rp 185/kg | Rp 175/kg | Rp 150/kg |
| Administrasi | Rp 25.000 | Rp 25.000 | Rp 20.000 | Rp 20.000 |
| Free Days | 3 hari | 3 hari | 4 hari | 5 hari |

### 6.3 Logika Resolusi Tarif

```
PRIORITAS LOOKUP TARIF (dari tertinggi ke terendah):

1. Cek tariff_agreements aktif untuk partner_id + tariff_component_id
   → Jika ada: gunakan override_rate dari agreement
2. Fallback ke tariff_rates standar untuk tariff_group_id + tariff_component_id
   → Gunakan rate dari tabel tariff_rates
```

**Implementasi di Laravel:**

```php
// app/Actions/Tariff/ResolveTariffRateAction.php
// Input : tariff_group_id, component_code, partner_id (nullable), airline_id (nullable)
// Output: TariffRateDTO { rate, minimum_charge, free_days, is_agreement }
```

---

## 7. Formula Lengkap Perhitungan Invoice

### 7.1 Alur Perhitungan Domestik Outgoing

```
[INPUT dari CWP]
  gross_weight, pallet_weight, dimensi (p×l×t per koli), pcs, partner_id

[HITUNG CAW]
  ACT-W = gross_weight − pallet_weight
  Vol-W = Σ(p×l×t×qty) ÷ 6.000            -- total semua koli
  CAW   = ceil_half(MAX(ACT-W, Vol-W))     -- dibulatkan 0,5 kg per MAWB

[RESOLVE TARIF]
  rates = ResolveTariffRateAction(group='DOM-OUT', partner_id)
  → {cargo_charge, handling, admin, storage}

[KOMPONEN BIAYA]
  Cargo Charge   = MAX(CAW × rates.cargo_charge, rates.cargo_min)
  Handling       = MAX(CAW × rates.handling,     rates.handling_min)
  Administrasi   = rates.admin (flat)
  storage_days   = DATEDIFF(today, cwp_date) − rates.free_days
  Storage        = MAX(0, storage_days) × CAW × rates.storage

[TOTAL]
  Total Invoice  = Cargo Charge + Handling + Administrasi + Storage
```

### 7.2 Alur Perhitungan Import Internasional

```
[INPUT dari MAWB & D/O]
  berat_mawb, tanggal_breakdown, tanggal_do, partner_id

[RESOLVE TARIF]
  rates = ResolveTariffRateAction(group='INTL-IMP', partner_id)

[HITUNG]
  storage_days   = DATEDIFF(tanggal_do, tanggal_breakdown)
  days_charged   = MAX(0, storage_days − rates.free_days)

[KOMPONEN BIAYA]
  Storage        = MAX(berat_mawb × days_charged × rates.storage, rates.storage_min)
  Handling       = MAX(berat_mawb × rates.handling, rates.handling_min)
  Administrasi   = rates.admin (flat)

[TOTAL]
  Total Invoice  = Storage + Handling + Administrasi
```

### 7.3 Alur Perhitungan Export Internasional

```
[INPUT dari CWP/BTB Export]
  chargeable_weight (sudah dihitung di CWP), tanggal_cwp, partner_id

[RESOLVE TARIF]
  rates = ResolveTariffRateAction(group='INTL-EXP', partner_id)

[KOMPONEN BIAYA]
  Cargo Charge   = MAX(CAW × rates.cargo_charge, rates.cargo_min)
  Handling       = MAX(CAW × rates.handling,     rates.handling_min)
  Administrasi   = rates.admin (flat)
  storage_days   = DATEDIFF(today, tanggal_cwp) − rates.free_days
  Storage        = MAX(0, storage_days) × CAW × rates.storage

[TOTAL]
  Total Invoice  = Cargo Charge + Handling + Administrasi + Storage
```

---

## 8. Aturan Validasi Pembayaran

| Kondisi | Aturan |
|---------|--------|
| Pembayaran CASH | Nominal diterima ≥ total invoice — wajib |
| Pembayaran CREDIT | Boleh < total invoice, wajib approval supervisor |
| Pembayaran DEPOSIT | Saldo deposit pelanggan harus ≥ total invoice |
| Kelebihan bayar (CASH) | Kembalian dihitung manual oleh kasir |
| Void Invoice | Hanya boleh jika invoice belum PAID; setelah PAID hanya supervisor/finance |
| Void setelah closing | Wajib approval finance + alasan tertulis |

---

## 9. Aturan Void & Koreksi

| Kondisi | Yang Dapat Melakukan | Syarat |
|---------|---------------------|--------|
| Void CWP (sebelum invoice) | Acceptance Checker | CWP belum ada invoice |
| Void CWP (setelah invoice UNPAID) | Supervisor | Void invoice dulu, lalu void CWP |
| Void Invoice (UNPAID) | Cashier | Invoice belum PAID |
| Void Invoice (PAID, sebelum closing) | Supervisor | Dengan alasan tertulis |
| Void Invoice (PAID, setelah closing) | Finance | Approval khusus, audit trail wajib |
| Koreksi berat | Acceptance Checker | Hanya jika CWP masih DRAFT |
| Ubah customer tagihan | Cashier | Sebelum invoice dicetak |

---

## 10. Implementasi di Laravel — Panduan Action Class

Berdasarkan dokumen ini, Action class yang perlu dibuat:

```php
// app/Actions/Tariff/CalculateChargeableWeightAction.php
// Input : gross_weight, pallet_weight, array $dimensions [['length','width','height','qty'],...]
// Output: DTO { act_weight, vol_weight, chargeable_weight }
// Catatan: pembulatan ke 0,5 kg dilakukan di level MAWB (setelah semua koli dijumlahkan)

// app/Actions/Tariff/ResolveTariffRateAction.php
// Input : string $group_code, int $partner_id = null, int $airline_id = null
// Output: TariffRateDTO per komponen (cargo_charge, handling, admin, storage, free_days, min_*)
// Logika: cek tariff_agreements aktif dulu → fallback ke tariff_rates standar

// app/Actions/Tariff/CalculateInvoiceAction.php
// Input : cwp_header_id (atau mawb_id), storage_in_date, storage_out_date = null
// Output: InvoiceDTO { lines[{charge_code, charge_name, amount}], total_amount }
// Dependency: ResolveTariffRateAction (injected via constructor)
```

**Relasi ke tabel DDL:**

```
tariff_groups      ←── tariff_components (charge types: CARGO_CHARGE, HANDLING, dll)
tariff_groups      ←── tariff_rates      (rate standar per group + component)
tariff_rates       ←── tariff_agreements (override rate per partner)
business_partners  ←── tariff_agreements
```

> **Referensi DDL lengkap:** Lihat `ddl_migration.md` — Section 6: Tariff Master

---

## Riwayat Dokumen

| Versi | Tanggal | Perubahan |
|-------|---------|-----------|
| 0.1 | 2026-07-01 | Draft awal — struktur, rumus CAW, komponen biaya |
| 0.2 | 2026-07-01 | Penambahan contoh rate default, konfirmasi aturan pembulatan per MAWB, hari libur tetap ditagih, contoh minimum charge, tarif per partner, hapus DDL (dipindah ke ddl_migration.md) |
