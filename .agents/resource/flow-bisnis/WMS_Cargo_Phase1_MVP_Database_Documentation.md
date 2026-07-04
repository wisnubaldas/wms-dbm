# WMS Cargo Phase 1 MVP - Database Documentation

## Overview

Dokumen ini menjelaskan struktur database **WMS Cargo Phase 1 MVP** yang terdiri dari:

- Master Data
- Domestic Outgoing
- Domestic Incoming
- Billing & Payment
- System & Audit

Referensi bisnis berasal dari SOP dan User Guide Warehouse Domestik yang mencakup proses CWP (Cargo Weighing Proof), Invoice/COR, Incoming Cargo, Delivery Order, dan Proof of Delivery.


---

# ERD Ringkas

```text
business_partners
    |
    +-- partner_role_maps
            |
            +-- partner_roles

airlines
airports
warehouses

cwp_headers
    +-- cwp_details
    +-- cwp_voids
    +-- invoices
            +-- invoice_details
            +-- payments

incoming_flights
    +-- incoming_manifests
            +-- incoming_breakdowns
                    +-- incoming_locations

delivery_orders
    +-- proof_of_delivery

audit_logs
document_sequences
```

---

# MASTER DATA

## business_partners

Master seluruh partner bisnis.

### Tujuan
Digunakan sebagai:

- Shipper
- Consignee
- Customer
- Agent
- Airline Partner

### Kolom

| Kolom | Tipe | Keterangan |
|---------|---------|---------|
| id | BIGINT UNSIGNED | PK |
| partner_code | VARCHAR(30) | Kode unik partner |
| partner_name | VARCHAR(255) | Nama partner |
| legal_name | VARCHAR(255) | Nama legal |
| partner_category | ENUM | INDIVIDUAL/COMPANY/GOVERNMENT |
| npwp | VARCHAR(30) | NPWP |
| phone | VARCHAR(50) | Telepon |
| email | VARCHAR(100) | Email |
| status | ENUM | ACTIVE/INACTIVE |
| created_at | TIMESTAMP | Waktu buat |
| updated_at | TIMESTAMP | Waktu update |

---

## partner_roles

Master role partner.

Contoh:

- SHIPPER
- CONSIGNEE
- CUSTOMER
- AIRLINE
- AGENT

---

## partner_role_maps

Mapping many-to-many antara partner dan role.

### Relasi

```text
business_partners (1)
        |
        +----< partner_role_maps >----+
                                      |
                              partner_roles (1)
```

---

## airlines

Master maskapai.

| Kolom | Tipe |
|---------|---------|
| id | BIGINT |
| airline_code | CHAR(2) |
| airline_name | VARCHAR(150) |
| active | BOOLEAN |

---

## airports

Master bandara.

| Kolom | Tipe |
|---------|---------|
| id | BIGINT |
| airport_code | CHAR(3) |
| airport_name | VARCHAR(150) |
| city_name | VARCHAR(100) |

---

## warehouses

Master gudang.

| Kolom | Tipe |
|---------|---------|
| warehouse_code | VARCHAR(20) |
| warehouse_name | VARCHAR(150) |
| warehouse_type | DOMESTIC/INTERNATIONAL |

---

# DOMESTIC OUTGOING

## cwp_headers

Header transaksi Cargo Weighing Proof (CWP).

### Fungsi

Mewakili satu transaksi timbang cargo outgoing.

### Relasi

```text
cwp_headers
    |
    +-- cwp_details
    +-- cwp_voids
    +-- invoices
```

### Kolom Penting

| Kolom | Tipe | Keterangan |
|---------|---------|---------|
| cwp_no | VARCHAR(30) | Nomor CWP |
| shipper_id | BIGINT | Partner pengirim |
| destination_airport_id | BIGINT | Bandara tujuan |
| airline_id | BIGINT | Airline |
| flight_no | VARCHAR(20) | Flight |
| total_pieces | INT | Total koli |
| gross_weight | DECIMAL(12,2) | Berat bruto |
| volume_weight | DECIMAL(12,2) | Berat volume |
| chargeable_weight | DECIMAL(12,2) | CAW |
| status | ENUM | DRAFT/POSTED/VOID |

---

## cwp_details

Detail SMU pada transaksi timbang.

### Relasi

```text
cwp_headers (1)
      |
      +----< cwp_details (N)
```

---

## cwp_voids

Menyimpan histori pembatalan CWP.

### Aturan

- Hanya dapat dilakukan sebelum invoice dibayar.
- Wajib menyimpan alasan void.

---

# BILLING

## invoices

Header invoice/COR.

### Fungsi

Tagihan berdasarkan CWP.

### Status

- UNPAID
- PAID
- VOID

### Relasi

```text
invoices
    |
    +-- invoice_details
    +-- payments
```

---

## invoice_details

Rincian tarif.

Contoh:

- Storage
- Handling
- Administration
- Cargo Charge

---

## payments

Pembayaran invoice.

### Metode

- CASH
- TRANSFER
- DEPOSIT

---

# DOMESTIC INCOMING

## incoming_flights

Master flight kedatangan.

### Status

- ARRIVED
- BREAKDOWN
- COMPLETED

### Relasi

```text
incoming_flights
      |
      +--- incoming_manifests
```

---

## incoming_manifests

Manifest cargo per flight.

### Relasi

```text
incoming_manifests
        |
        +--- incoming_breakdowns
```

---

## incoming_breakdowns

Hasil breakdown cargo.

### Status

- STORAGE
- INVOICED
- PAID
- DO_ISSUED
- DELIVERED
- SHORTLANDED
- ON_HOLD
- BAHANDEL
- VOID

`previous_status` menyimpan status sebelum `ON_HOLD`/`BAHANDEL` agar status dapat dipulihkan saat hold dilepas. Alur normal domestik incoming adalah `STORAGE → INVOICED → PAID → DO_ISSUED → DELIVERED`.

### Fungsi

Mencatat cargo hasil bongkar yang masuk gudang.

---

## incoming_locations

Lokasi penyimpanan cargo.

### Relasi

```text
incoming_breakdowns
          |
          +--- incoming_locations
```

Contoh lokasi:

```text
A-01-01
A-01-02
B-02-01
```

---

## delivery_orders

Delivery Order (DO).

### Fungsi

Dokumen pengeluaran cargo dari gudang.

### Status

- OPEN
- RELEASED
- VOID

---

## proof_of_delivery

Bukti serah terima cargo.

### Relasi

```text
delivery_orders
       |
       +--- proof_of_delivery
```

Data yang disimpan:

- Nama penerima
- Nomor identitas
- Waktu serah terima

---

# SYSTEM

## document_sequences

Generator nomor dokumen.

Digunakan untuk:

- CWP
- Invoice
- DO
- OR

---

## audit_logs

Audit seluruh perubahan data.

### Action

- INSERT
- UPDATE
- DELETE
- VOID

### Tujuan

Memenuhi kebutuhan:

- Tracking
- Investigasi
- Compliance
- Monitoring

---

# WORKFLOW BISNIS

## Outgoing

```text
Customer
    |
Acceptance (CWP)
    |
Invoice/COR
    |
Payment
    |
Ready For Flight
```

## Incoming

```text
Flight Arrival
      |
Manifest
      |
Breakdown
      |
Storage
      |
Delivery Order
      |
Proof Of Delivery
```

---

# Catatan Pengembangan Berikutnya

Phase 1 MVP masih sederhana.

Untuk Production Ready disarankan menambah:

- COR / Official Receipt
- DRSC
- Monitoring Outgoing
- Monitoring Incoming
- Stock Opname
- Build Up
- Offload
- Storage Charge
- Attachment Dokumen
- Role Access
- Workflow Approval
- Dashboard Operasional
- Multi Warehouse
- CEISA Integration
