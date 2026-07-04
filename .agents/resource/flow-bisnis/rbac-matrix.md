# RBAC Matrix — WMS (Warehouse Management System)

> Dokumen ini mendefinisikan **Role-Based Access Control (RBAC)** untuk sistem WMS.
> Mencakup deskripsi semua role, matrix aksi per modul, konfigurasi Spatie Permission,
> dan contoh implementasi Laravel Policy.
>
> **Referensi:** `user-story-gudang-domestik-incoming-outgoing.md`, `user-story-backlog-import-export-mau.md`

---

## 1. Deskripsi 10 Role

| No | Role Name             | Display Name           | Tanggung Jawab Utama                                                                                                   |
| -- | --------------------- | ---------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| 1  | `admin`               | Administrator          | Mengelola seluruh sistem: user management, master data, audit log, dan konfigurasi global                              |
| 2  | `supervisor`          | Supervisor             | Mengawasi operasional gudang, memberikan override/approval, void transaksi, hold/release cargo                         |
| 3  | `acceptance_checker`  | Acceptance / Checker   | Melakukan penimbangan cargo, input CWP/BTB, breakdown checklist, damage report, dan irregularity                       |
| 4  | `storage_checker`     | Storage Checker        | Mencatat lokasi storage, relokasi cargo, stock opname, build-up export, input lokasi incoming/export                   |
| 5  | `cashier`             | Kasir                  | Membuat invoice/OR, mengkonfirmasi pembayaran, rekap per shift, void invoice (dengan syarat)                           |
| 6  | `delivery_checker`    | Delivery Checker       | Memvalidasi dan melepas cargo keluar gudang (release import), membuat proof of delivery/surat jalan                    |
| 7  | `document_staff`      | Document Process Staff | Membuat NOA, D/O, checklist dokumen, SPPB/SPBM input, Pecah PU, PEB/KTKR, manifest export, dokumen kepabeanan         |
| 8  | `movement_control`    | Movement Control       | Mengelola booking status MAWB/HAWB, space allotment airline, perencanaan build-up, monitoring pergerakan cargo         |
| 9  | `edi_operator`        | EDI Operator           | Input/parse FFM manifest, input PEB/PEN, integrasi data EDI airline, membuat manifest export final                    |
| 10 | `finance`             | Finance / Keuangan     | Laporan keuangan, closing shift, rekonsiliasi, void invoice pasca closing (dengan otorisasi khusus), audit keuangan    |

---

## 2. Matrix Aksi per Modul

**Legenda:**
- `C` = Create (Buat baru)
- `R` = Read (Lihat/Baca)
- `U` = Update (Edit)
- `Void` = Void/Cancel/Delete
- `X` = No Access (Tidak punya akses)

### 2.1 — Master Data (Partners, Airlines, Airports, Warehouses, Tariff)

| Modul / Aksi         | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| -------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Business Partners    | CRUG  | R          | R                  | R               | R       | R                | R              | R                | R            | R       |
| Airlines             | CRUG  | R          | R                  | R               | R       | R                | R              | CRU              | R            | R       |
| Airports / Stations  | CRUG  | R          | R                  | R               | R       | R                | R              | R                | R            | R       |
| Warehouses / Area    | CRUG  | R          | R                  | R               | X       | X                | X              | R                | X            | R       |
| Tariff Master        | CRUG  | R          | X                  | X               | R       | X                | X              | X                | X            | CRU     |

> `G` = Hapus permanen (khusus admin)

### 2.2 — Kind of Goods & Storage Location

| Modul / Aksi         | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| -------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Kind of Goods        | CRUG  | CRU        | R                  | R               | R       | R                | R              | R                | R            | R       |
| Storage Location     | CRUG  | CRU        | X                  | CRU             | X       | X                | X              | R                | X            | R       |

### 2.3 — CWP / BTB — Acceptance Outgoing

| Aksi                        | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Create CWP/BTB              | C     | C          | C                  | X               | X       | X                | X              | X                | X            | X       |
| Read/Monitor CWP            | R     | R          | R                  | R               | R       | R                | R              | R                | X            | R       |
| Update CWP (sebelum print)  | U     | U          | U                  | X               | X       | X                | X              | X                | X            | X       |
| Print CWP                   | R     | R          | R                  | X               | X       | X                | X              | X                | X            | X       |

### 2.4 — CWP — Void

| Aksi             | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ---------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Void CWP/BTB     | Void  | Void       | Void (sebelum bayar) | X             | X       | X                | X              | X                | X            | X       |

> Catatan: `acceptance_checker` hanya bisa void jika CWP belum ada invoice/pembayaran.
> `supervisor` dan `admin` bisa void dalam kondisi lebih luas dengan override reason.

### 2.5 — Invoice / Official Receipt

| Aksi                      | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Buat Invoice / OR         | C     | C          | X                  | X               | C       | X                | X              | X                | X            | X       |
| Lihat Invoice             | R     | R          | R                  | X               | R       | R                | R              | X                | X            | R       |
| Print Invoice             | R     | R          | X                  | X               | R       | X                | R              | X                | X            | R       |
| Ubah Customer Penagihan   | U     | U          | X                  | X               | U       | X                | X              | X                | X            | X       |

### 2.6 — Payment Konfirmasi

| Aksi                        | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Konfirmasi Pembayaran       | U     | U          | X                  | X               | U       | X                | X              | X                | X            | U       |
| Lihat Status Pembayaran     | R     | R          | R                  | X               | R       | R                | R              | X                | X            | R       |
| Rekap OR/Invoice per Shift  | R     | R          | X                  | X               | R       | X                | X              | X                | X            | R       |

### 2.7 — Invoice Void

| Aksi                      | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Void Invoice (pre-close)  | Void  | Void       | X                  | X               | Void    | X                | X              | X                | X            | Void    |
| Void Invoice (post-close) | Void  | Void       | X                  | X               | X       | X                | X              | X                | X            | Void    |

### 2.8 — Delivery Order (DO)

| Aksi                    | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ----------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Buat D/O                | C     | C          | X                  | X               | X       | X                | C              | X                | X            | X       |
| Lihat D/O               | R     | R          | R                  | R               | R       | R                | R              | R                | X            | R       |
| Print D/O               | R     | R          | X                  | X               | X       | R                | R              | X                | X            | X       |
| Void D/O                | Void  | Void       | X                  | X               | X       | X                | Void           | X                | X            | X       |
| Checklist Dokumen D/O   | U     | U          | X                  | X               | X       | U                | U              | X                | X            | X       |

### 2.9 — Breakdown Incoming

| Aksi                         | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ---------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Input Flight Arrival         | C     | C          | C                  | X               | X       | X                | X              | C                | C            | X       |
| Input Manifest               | C     | C          | C                  | X               | X       | X                | X              | X                | C            | X       |
| Buat Breakdown Checklist     | C     | C          | C                  | X               | X       | X                | X              | X                | X            | X       |
| Lihat/Monitor Breakdown      | R     | R          | R                  | R               | X       | R                | R              | R                | R            | X       |
| Input Damage Report          | C     | C          | C                  | X               | X       | X                | X              | X                | X            | X       |
| Input Irregularity           | C     | C          | C                  | X               | X       | X                | X              | X                | X            | X       |

### 2.10 — Build-Up Export

| Aksi                        | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Build-Up Planning           | C     | C          | X                  | C               | X       | X                | X              | C                | X            | X       |
| Proses Build-Up (load ULD)  | U     | U          | X                  | U               | X       | X                | X              | U                | X            | X       |
| Timbang ULD / Cetak Label   | U     | U          | X                  | U               | X       | X                | X              | X                | X            | X       |
| Buat Loading Checklist      | C     | C          | X                  | C               | X       | X                | X              | C                | X            | X       |
| Catat Offload Cargo         | C     | C          | X                  | C               | X       | X                | X              | C                | X            | X       |

### 2.11 — Irregularity Report

| Aksi                          | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ----------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Buat Irregularity Report      | C     | C          | C                  | X               | X       | X                | X              | X                | X            | X       |
| Lihat Irregularity Report     | R     | R          | R                  | R               | X       | R                | R              | R                | X            | X       |
| Update/Tindak Lanjut          | U     | U          | U                  | X               | X       | X                | U              | X                | X            | X       |

### 2.12 — Cargo Hold / Release Hold

| Aksi                   | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ---------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Tandai Hold (ON_HOLD)  | U     | U          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Lepas Hold             | U     | U          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Tandai Bahandel        | U     | U          | X                  | X               | X       | X                | U              | X                | X            | X       |
| Lihat Status Hold      | R     | R          | R                  | R               | R       | R                | R              | R                | X            | R       |

### 2.13 — NOA (Notice of Arrival)

| Aksi                   | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ---------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Buat NOA               | C     | C          | X                  | X               | X       | X                | C              | X                | X            | X       |
| Catat Pengiriman NOA   | U     | U          | X                  | X               | X       | X                | U              | X                | X            | X       |
| Lihat/Print NOA        | R     | R          | R                  | X               | X       | R                | R              | X                | X            | X       |

### 2.14 — Dokumen Kepabeanan (SPPB, PEB)

| Aksi                          | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ----------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Input SPPB/SPBM (Import)      | C     | C          | X                  | X               | X       | X                | C              | X                | X            | X       |
| Input PEB/PEN/KTKR (Export)   | C     | C          | X                  | X               | X       | X                | C              | X                | C            | X       |
| Proses Pecah PU               | C     | C          | X                  | X               | X       | X                | C              | X                | X            | X       |
| Upload Dokumen Kepabeanan     | C     | C          | X                  | X               | X       | X                | C              | X                | C            | X       |
| Lihat Status Customs          | R     | R          | R                  | R               | R       | R                | R              | R                | R            | R       |

### 2.15 — Laporan & Rekap per Shift

| Aksi                          | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| ----------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Laporan CWP per Shift         | R     | R          | R                  | X               | R       | X                | X              | X                | X            | R       |
| Laporan Breakdown per Shift   | R     | R          | R                  | R               | X       | X                | X              | R                | X            | X       |
| Laporan Stock Outgoing        | R     | R          | R                  | R               | X       | R                | X              | R                | X            | X       |
| Laporan Stock Incoming        | R     | R          | R                  | R               | X       | R                | R              | R                | X            | X       |
| Laporan Cargo Keluar (DO)     | R     | R          | X                  | R               | R       | R                | R              | R                | X            | R       |
| Export Rekap ke Excel/PDF     | R     | R          | R                  | R               | R       | R                | R              | R                | X            | R       |

### 2.16 — Laporan Keuangan / Closing

| Aksi                        | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Rekap Invoice per Shift     | R     | R          | X                  | X               | R       | X                | X              | X                | X            | R       |
| Proses Closing Finance      | X     | X          | X                  | X               | X       | X                | X              | X                | X            | C       |
| Lihat Laporan Keuangan      | R     | R          | X                  | X               | X       | X                | X              | X                | X            | R       |
| Reconciliation Report       | R     | R          | X                  | X               | X       | X                | X              | X                | X            | R       |

### 2.17 — Audit Log

| Aksi                  | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Lihat Audit Log       | R     | R          | X                  | X               | X       | X                | X              | X                | X            | R       |
| Export Audit Log      | R     | R          | X                  | X               | X       | X                | X              | X                | X            | R       |
| Filter Audit Log      | R     | R          | X                  | X               | X       | X                | X              | X                | X            | R       |

### 2.18 — User Management

| Aksi                  | admin | supervisor | acceptance_checker | storage_checker | cashier | delivery_checker | document_staff | movement_control | edi_operator | finance |
| --------------------- | ----- | ---------- | ------------------ | --------------- | ------- | ---------------- | -------------- | ---------------- | ------------ | ------- |
| Buat User Baru        | C     | X          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Edit User             | U     | X          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Assign Role           | U     | X          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Nonaktifkan User      | U     | X          | X                  | X               | X       | X                | X              | X                | X            | X       |
| Lihat Daftar User     | R     | R          | X                  | X               | X       | X                | X              | X                | X            | X       |

---

## 3. Konfigurasi Spatie Permission

### Daftar Permissions (untuk Seeder)

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder untuk mendefinisikan seluruh permission dan role WMS.
 *
 * Format permission: module.action
 * Jalankan dengan: php artisan db:seed --class=RolesAndPermissionsSeeder
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─────────────────────────────────────────
        // Definisi semua Permission
        // ─────────────────────────────────────────
        $permissions = [
            // Master Data
            'master-data.view',
            'master-data.create',
            'master-data.update',
            'master-data.delete',

            // Tariff
            'tariff.view',
            'tariff.create',
            'tariff.update',

            // CWP / BTB Outgoing
            'cwp.view',
            'cwp.create',
            'cwp.update',
            'cwp.print',
            'cwp.void',

            // Invoice / OR
            'invoice.view',
            'invoice.create',
            'invoice.update',
            'invoice.print',
            'invoice.void',
            'invoice.void-after-close',

            // Payment
            'payment.confirm',
            'payment.view',
            'payment.recap',

            // Delivery Order
            'do.view',
            'do.create',
            'do.print',
            'do.void',
            'do.checklist',

            // Breakdown Incoming
            'breakdown.view',
            'breakdown.create',
            'breakdown.update',
            'breakdown.damage-report',
            'breakdown.irregularity',

            // Build-Up Export
            'buildup.view',
            'buildup.planning',
            'buildup.process',
            'buildup.weigh-uld',
            'buildup.loading-checklist',
            'buildup.offload',

            // NOA
            'noa.view',
            'noa.create',
            'noa.send',

            // Customs Documents
            'customs.view',
            'customs.input-sppb',
            'customs.input-peb',
            'customs.pecah-pu',
            'customs.upload-doc',

            // Cargo Hold
            'cargo-hold.view',
            'cargo-hold.set',
            'cargo-hold.release',
            'cargo-hold.bahandel',

            // Storage
            'storage.view',
            'storage.input-location',
            'storage.relocate',
            'storage.stock-opname',

            // Reports
            'report.cwp-shift',
            'report.breakdown-shift',
            'report.stock-outgoing',
            'report.stock-incoming',
            'report.cargo-out',
            'report.export',

            // Finance
            'finance.invoice-recap',
            'finance.closing',
            'finance.report',
            'finance.reconciliation',

            // Audit Log
            'audit-log.view',
            'audit-log.export',

            // User Management
            'user.view',
            'user.create',
            'user.update',
            'user.assign-role',
            'user.deactivate',

            // Flight & Manifest
            'flight.create',
            'flight.view',
            'manifest.create',
            'manifest.view',
            'manifest.import-ffm',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ─────────────────────────────────────────
        // Definisi Role dan assign Permissions
        // ─────────────────────────────────────────

        // 1. Admin — akses penuh semua permission
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // 2. Supervisor
        $supervisor = Role::firstOrCreate(['name' => 'supervisor']);
        $supervisor->syncPermissions([
            'master-data.view',
            'cwp.view', 'cwp.create', 'cwp.update', 'cwp.print', 'cwp.void',
            'invoice.view', 'invoice.create', 'invoice.print', 'invoice.void',
            'invoice.void-after-close',
            'payment.confirm', 'payment.view', 'payment.recap',
            'do.view', 'do.create', 'do.print', 'do.void', 'do.checklist',
            'breakdown.view', 'breakdown.create', 'breakdown.update',
            'breakdown.damage-report', 'breakdown.irregularity',
            'buildup.view', 'buildup.planning', 'buildup.process',
            'buildup.weigh-uld', 'buildup.loading-checklist', 'buildup.offload',
            'noa.view', 'noa.create', 'noa.send',
            'customs.view', 'customs.input-sppb', 'customs.input-peb',
            'customs.pecah-pu', 'customs.upload-doc',
            'cargo-hold.view', 'cargo-hold.set', 'cargo-hold.release', 'cargo-hold.bahandel',
            'storage.view', 'storage.input-location', 'storage.relocate', 'storage.stock-opname',
            'report.cwp-shift', 'report.breakdown-shift', 'report.stock-outgoing',
            'report.stock-incoming', 'report.cargo-out', 'report.export',
            'finance.invoice-recap', 'finance.report',
            'audit-log.view', 'audit-log.export',
            'user.view',
            'flight.create', 'flight.view', 'manifest.create', 'manifest.view',
        ]);

        // 3. Acceptance Checker
        $acceptanceChecker = Role::firstOrCreate(['name' => 'acceptance_checker']);
        $acceptanceChecker->syncPermissions([
            'master-data.view',
            'cwp.view', 'cwp.create', 'cwp.update', 'cwp.print', 'cwp.void',
            'breakdown.view', 'breakdown.create', 'breakdown.update',
            'breakdown.damage-report', 'breakdown.irregularity',
            'flight.create', 'flight.view', 'manifest.create', 'manifest.view',
            'customs.view',
            'cargo-hold.view',
            'storage.view',
            'report.cwp-shift', 'report.breakdown-shift', 'report.export',
        ]);

        // 4. Storage Checker
        $storageChecker = Role::firstOrCreate(['name' => 'storage_checker']);
        $storageChecker->syncPermissions([
            'master-data.view',
            'breakdown.view',
            'storage.view', 'storage.input-location', 'storage.relocate', 'storage.stock-opname',
            'buildup.view', 'buildup.planning', 'buildup.process',
            'buildup.weigh-uld', 'buildup.loading-checklist', 'buildup.offload',
            'cargo-hold.view',
            'customs.view',
            'report.stock-outgoing', 'report.stock-incoming', 'report.cargo-out', 'report.export',
            'flight.view', 'manifest.view',
        ]);

        // 5. Cashier
        $cashier = Role::firstOrCreate(['name' => 'cashier']);
        $cashier->syncPermissions([
            'master-data.view', 'tariff.view',
            'cwp.view',
            'invoice.view', 'invoice.create', 'invoice.update', 'invoice.print', 'invoice.void',
            'payment.confirm', 'payment.view', 'payment.recap',
            'do.view',
            'customs.view',
            'cargo-hold.view',
            'report.cwp-shift', 'report.cargo-out', 'report.export',
            'finance.invoice-recap',
        ]);

        // 6. Delivery Checker
        $deliveryChecker = Role::firstOrCreate(['name' => 'delivery_checker']);
        $deliveryChecker->syncPermissions([
            'master-data.view',
            'cwp.view',
            'invoice.view', 'invoice.print',
            'payment.view',
            'do.view', 'do.print', 'do.checklist',
            'breakdown.view',
            'storage.view',
            'cargo-hold.view',
            'customs.view',
            'report.stock-incoming', 'report.cargo-out', 'report.export',
        ]);

        // 7. Document Staff
        $documentStaff = Role::firstOrCreate(['name' => 'document_staff']);
        $documentStaff->syncPermissions([
            'master-data.view',
            'cwp.view',
            'invoice.view', 'invoice.print',
            'do.view', 'do.create', 'do.print', 'do.void', 'do.checklist',
            'breakdown.view', 'breakdown.irregularity',
            'noa.view', 'noa.create', 'noa.send',
            'customs.view', 'customs.input-sppb', 'customs.input-peb',
            'customs.pecah-pu', 'customs.upload-doc',
            'cargo-hold.view', 'cargo-hold.bahandel',
            'storage.view',
            'flight.view', 'manifest.view', 'manifest.create',
            'report.stock-incoming', 'report.cargo-out', 'report.export',
        ]);

        // 8. Movement Control
        $movementControl = Role::firstOrCreate(['name' => 'movement_control']);
        $movementControl->syncPermissions([
            'master-data.view',
            'cwp.view',
            'breakdown.view',
            'buildup.view', 'buildup.planning', 'buildup.process', 'buildup.offload',
            'storage.view',
            'cargo-hold.view',
            'customs.view',
            'flight.create', 'flight.view', 'manifest.view',
            'report.stock-outgoing', 'report.breakdown-shift', 'report.export',
        ]);

        // 9. EDI Operator
        $ediOperator = Role::firstOrCreate(['name' => 'edi_operator']);
        $ediOperator->syncPermissions([
            'master-data.view',
            'customs.view', 'customs.input-peb', 'customs.upload-doc',
            'flight.view', 'manifest.create', 'manifest.view', 'manifest.import-ffm',
            'cwp.view',
            'breakdown.view',
            'buildup.view',
        ]);

        // 10. Finance
        $finance = Role::firstOrCreate(['name' => 'finance']);
        $finance->syncPermissions([
            'master-data.view', 'tariff.view', 'tariff.create', 'tariff.update',
            'invoice.view', 'invoice.print', 'invoice.void', 'invoice.void-after-close',
            'payment.confirm', 'payment.view', 'payment.recap',
            'finance.invoice-recap', 'finance.closing', 'finance.report', 'finance.reconciliation',
            'audit-log.view', 'audit-log.export',
            'customs.view',
            'report.cwp-shift', 'report.cargo-out', 'report.export',
        ]);
    }
}
```

---

## 4. Implementasi Laravel Policy

### 4.1 — InvoicePolicy

```php
<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

/**
 * Policy untuk otorisasi aksi pada entitas Invoice.
 *
 * Memastikan hanya role yang berwenang yang dapat membuat, mencetak,
 * melakukan void, atau melihat invoice.
 */
class InvoicePolicy
{
    /**
     * Menentukan apakah user dapat melihat daftar invoice.
     *
     * @param  User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('invoice.view');
    }

    /**
     * Menentukan apakah user dapat melihat detail invoice tertentu.
     *
     * @param  User     $user
     * @param  Invoice  $invoice
     * @return bool
     */
    public function view(User $user, Invoice $invoice): bool
    {
        return $user->hasPermissionTo('invoice.view');
    }

    /**
     * Menentukan apakah user dapat membuat invoice baru.
     *
     * @param  User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('invoice.create');
    }

    /**
     * Menentukan apakah user dapat melakukan void invoice.
     * Aturan bisnis:
     * - Sebelum closing: cashier, supervisor, finance
     * - Setelah closing: hanya supervisor dan finance
     *
     * @param  User     $user
     * @param  Invoice  $invoice
     * @return bool
     */
    public function void(User $user, Invoice $invoice): bool
    {
        if ($invoice->isAfterFinanceClose()) {
            return $user->hasPermissionTo('invoice.void-after-close');
        }

        return $user->hasPermissionTo('invoice.void');
    }

    /**
     * Menentukan apakah user dapat mencetak invoice.
     *
     * @param  User     $user
     * @param  Invoice  $invoice
     * @return bool
     */
    public function print(User $user, Invoice $invoice): bool
    {
        return $user->hasPermissionTo('invoice.print');
    }
}
```

### 4.2 — CwpPolicy

```php
<?php

namespace App\Policies;

use App\Models\Cwp;
use App\Models\User;

/**
 * Policy untuk otorisasi aksi pada entitas CWP (Cargo Weighing Proof).
 *
 * Mengatur siapa yang bisa membuat, mencetak, dan melakukan void CWP/BTB.
 */
class CwpPolicy
{
    /**
     * Menentukan apakah user dapat melihat daftar CWP.
     *
     * @param  User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('cwp.view');
    }

    /**
     * Menentukan apakah user dapat membuat CWP baru.
     *
     * @param  User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('cwp.create');
    }

    /**
     * Menentukan apakah user dapat melakukan void CWP.
     * Aturan bisnis:
     * - CWP hanya bisa divoid jika status masih WEIGHED (belum dibayar)
     * - acceptance_checker bisa void miliknya sendiri (sebelum bayar)
     * - supervisor dan admin bisa void dengan override
     *
     * @param  User  $user
     * @param  Cwp   $cwp
     * @return bool
     */
    public function void(User $user, Cwp $cwp): bool
    {
        if (! $user->hasPermissionTo('cwp.void')) {
            return false;
        }

        // CWP yang sudah dibayar hanya bisa divoid oleh supervisor/admin
        if ($cwp->hasPaidInvoice()) {
            return $user->hasRole(['admin', 'supervisor']);
        }

        return true;
    }
}
```

### 4.3 — DeliveryOrderPolicy

```php
<?php

namespace App\Policies;

use App\Models\DeliveryOrder;
use App\Models\User;

/**
 * Policy untuk otorisasi aksi pada entitas Delivery Order (D/O).
 *
 * Mengatur siapa yang bisa membuat, mencetak, dan melakukan void D/O.
 * D/O adalah dokumen krusial yang mengizinkan cargo keluar gudang.
 */
class DeliveryOrderPolicy
{
    /**
     * Menentukan apakah user dapat melihat daftar D/O.
     *
     * @param  User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('do.view');
    }

    /**
     * Menentukan apakah user dapat membuat D/O baru.
     * Hanya document_staff, supervisor, dan admin yang berwenang.
     *
     * @param  User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('do.create');
    }

    /**
     * Menentukan apakah user dapat melakukan void D/O.
     * Aturan bisnis:
     * - D/O tidak bisa divoid jika cargo sudah RELEASED
     * - Hanya supervisor dan document_staff yang berwenang
     *
     * @param  User           $user
     * @param  DeliveryOrder  $do
     * @return bool
     */
    public function void(User $user, DeliveryOrder $do): bool
    {
        if (! $user->hasPermissionTo('do.void')) {
            return false;
        }

        // D/O tidak bisa divoid jika cargo sudah keluar
        if ($do->cargo->isReleased()) {
            return $user->hasRole('admin');
        }

        return true;
    }

    /**
     * Menentukan apakah user dapat mencetak D/O.
     *
     * @param  User           $user
     * @param  DeliveryOrder  $do
     * @return bool
     */
    public function print(User $user, DeliveryOrder $do): bool
    {
        return $user->hasPermissionTo('do.print');
    }

    /**
     * Menentukan apakah user dapat melakukan checklist dokumen D/O.
     *
     * @param  User           $user
     * @param  DeliveryOrder  $do
     * @return bool
     */
    public function checklist(User $user, DeliveryOrder $do): bool
    {
        return $user->hasPermissionTo('do.checklist');
    }
}
```

### Registrasi Policy di AuthServiceProvider

```php
<?php

// app/Providers/AuthServiceProvider.php
namespace App\Providers;

use App\Models\Cwp;
use App\Models\Invoice;
use App\Models\DeliveryOrder;
use App\Policies\CwpPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\DeliveryOrderPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

/**
 * Provider untuk mendaftarkan semua Laravel Policy WMS.
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * Pemetaan Model ke Policy-nya.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Invoice::class       => InvoicePolicy::class,
        Cwp::class           => CwpPolicy::class,
        DeliveryOrder::class => DeliveryOrderPolicy::class,
    ];

    /**
     * Registrasi service authentication dan authorization.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
```

### Penggunaan di Controller

```php
<?php

namespace App\Http\Controllers;

use App\Actions\Cwp\VoidCwpAction;
use App\Models\Cwp;
use Illuminate\Http\Request;

/**
 * Controller tipis untuk modul CWP.
 * Business logic diserahkan ke Action class.
 */
class CwpController extends Controller
{
    /**
     * Void CWP dengan validasi policy dan business rules.
     *
     * @param  Request       $request
     * @param  Cwp           $cwp
     * @param  VoidCwpAction $action
     * @return \Illuminate\Http\JsonResponse
     */
    public function void(Request $request, Cwp $cwp, VoidCwpAction $action): \Illuminate\Http\JsonResponse
    {
        // Laravel Policy check — otomatis throw 403 jika tidak authorized
        $this->authorize('void', $cwp);

        $request->validate([
            'reason' => ['required', 'string', 'min:10'],
        ]);

        $result = $action($cwp, $request->only('reason'));

        return response()->json([
            'message' => 'CWP berhasil divoid.',
            'data'    => $result,
        ]);
    }
}
```

---

*Dokumen ini dibuat berdasarkan user story WMS, SOP operasional gudang MAU, dan standar Laravel RBAC dengan Spatie Permission.*
*Versi: 1.0 | Tanggal: 2026-07-01*
