# State Machine Cargo — WMS (Warehouse Management System)

> Dokumen ini mendefinisikan semua kemungkinan **status cargo** dan **transisi antar status** untuk keempat alur utama operasional gudang:
> Domestik Outgoing, Domestik Incoming, Import Internasional (MAU), dan Export Internasional (MAU).
>
> **Referensi:**
> - `user-story-gudang-domestik-incoming-outgoing.md`
> - `user-story-backlog-import-export-mau.md`
> - SOP Warehouse dari `manual-system-lama/`

---

## Daftar Role

| Kode Role             | Display Name           |
| --------------------- | ---------------------- |
| `admin`               | Administrator          |
| `supervisor`          | Supervisor             |
| `acceptance_checker`  | Acceptance / Checker   |
| `storage_checker`     | Storage Checker        |
| `cashier`             | Kasir                  |
| `delivery_checker`    | Delivery Checker       |
| `document_staff`      | Document Process Staff |
| `movement_control`    | Movement Control       |
| `edi_operator`        | EDI Operator           |
| `finance`             | Finance / Keuangan     |

---

## Alur 1 — Domestik Outgoing (CWP / BTB)

Alur ini mencakup proses penerimaan dan pengiriman cargo domestik, mulai dari penimbangan (Acceptance) hingga keberangkatan (Build-Up / Dispatch).

### Diagram Status

```
[DRAFT] ──── penimbangan & simpan CWP ────► [WEIGHED]
                                                  │
                          ┌── void (sebelum bayar) ──► [VOID]
                          │
                  invoice + konfirmasi bayar
                          │
                       [PAID]
                          │
                cargo masuk storage
                          │
                      [STORED]
                          │
          ┌───────────────┤
          │               │
     build-up selesai  offload
          │               │
   [DISPATCHED]        [VOID]
```

### Status

| Status       | Deskripsi                                                                                     |
| ------------ | --------------------------------------------------------------------------------------------- |
| `DRAFT`      | Data CWP/BTB baru diinput oleh acceptance checker, belum disimpan/dicetak secara final.      |
| `WEIGHED`    | CWP/BTB telah disimpan dan dicetak. Nomor CWP terbentuk otomatis. Menunggu pembayaran.       |
| `PAID`       | Invoice/Official Receipt telah diterbitkan dan pembayaran dikonfirmasi oleh kasir.            |
| `STORED`     | Cargo telah masuk ke area storage gudang dan lokasi telah dicatat oleh storage checker.       |
| `DISPATCHED` | Cargo telah masuk build-up, dokumen build-up dicetak, dan cargo diserahkan ke airline/GHA.   |
| `VOID`       | CWP/BTB atau invoice dibatalkan dengan alasan tercatat. Status terminal — tidak bisa diubah. |

### Transisi Status

#### T1: DRAFT → WEIGHED

| Atribut       | Detail                                                                                           |
| ------------- | ------------------------------------------------------------------------------------------------ |
| **Event**     | Acceptance checker menyimpan dan mencetak CWP/BTB                                               |
| **Role**      | `acceptance_checker`                                                                             |
| **Aksi**      | Sistem generate nomor CWP otomatis; berat dari timbangan direkam; CAW dihitung (ACT-W vs Vol-W) |
| **Prasyarat** | Nomor SMU, customer/shipper, airline, destination, flight, koli, dan berat gross terisi          |

#### T2: WEIGHED → PAID

| Atribut       | Detail                                                                                        |
| ------------- | --------------------------------------------------------------------------------------------- |
| **Event**     | Kasir membuat invoice dan mengkonfirmasi pembayaran                                           |
| **Role**      | `cashier`                                                                                     |
| **Aksi**      | Sistem menghitung biaya berdasarkan tariff master; nomor OR/invoice terbentuk; status diubah  |
| **Prasyarat** | CWP berstatus `WEIGHED`; belum ada invoice aktif untuk CWP ini                               |

#### T3: PAID → STORED

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Storage checker mencatat lokasi cargo di gudang                                             |
| **Role**      | `storage_checker`                                                                           |
| **Aksi**      | Sistem menyimpan lokasi, tanggal masuk storage, pcs; stock outgoing bertambah               |
| **Prasyarat** | Status `PAID`; lokasi gudang valid dan kapasitas tersedia                                   |

#### T4: STORED → DISPATCHED

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Petugas delivery menyelesaikan build-up dan dokumen build-up dicetak                        |
| **Role**      | `delivery_checker`, `supervisor`                                                            |
| **Aksi**      | Nomor build-up di-generate; status seluruh SMU dalam build-up berubah; stock berkurang     |
| **Prasyarat** | Status `STORED`; pcs build-up <= pcs actual; airline, flight, dan destination cocok        |

#### T5: WEIGHED → VOID

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Petugas acceptance atau supervisor melakukan void CWP                                       |
| **Role**      | `acceptance_checker`, `supervisor`                                                          |
| **Aksi**      | Status berubah menjadi VOID; alasan void, user, dan timestamp dicatat di audit log         |
| **Prasyarat** | Status `WEIGHED`; **belum ada invoice/pembayaran** atas CWP ini                            |

#### T6: STORED → VOID (Offload)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Cargo offload (batal berangkat atau berganti flight)                                         |
| **Role**      | `delivery_checker`, `supervisor`                                                             |
| **Aksi**      | Status diubah ke VOID atau sub-status OFFLOAD; alasan dicatat; stock dikembalikan           |
| **Prasyarat** | Status `STORED`; belum dalam proses build-up aktif; persetujuan supervisor diperlukan       |

### Status Terminal

| Status       | Terminal? | Keterangan                                             |
| ------------ | --------- | ------------------------------------------------------ |
| `DISPATCHED` | Ya        | Cargo sudah diberangkatkan, tidak ada aksi lebih lanjut |
| `VOID`       | Ya        | Dokumen dibatalkan, tidak bisa di-reaktivasi           |

---

## Alur 2 — Domestik Incoming (Breakdown → DO)

Alur ini mencakup penerimaan cargo dari pesawat (incoming), proses breakdown, storage, **penerbitan invoice terlebih dahulu**, baru DO bisa diterbitkan, hingga cargo keluar.

### Diagram Status

```
[SCHEDULED] ─── pesawat datang ──► [ARRIVED]
                                        │
                              breakdown diinput
                                        │
                                  [BREAKDOWN]
                                        │
                      ┌─────────────────┼─────────────────┐
                 cargo stored       shortlanded          damaged
                      │                 │                   │
                  [STORED]       [SHORTLANDED]           [DAMAGED]
                      │                                      │
                      │                            ┌── ON_HOLD ──┐
                      │                            │  (eksplisit) │
                      │                            └─────────────┘
              invoice terbit
                      │
                 [INVOICED]
                      │
              invoice dibayar
                      │
                   [PAID]
                      │
              DO diterbitkan
                      │
                 [DO_ISSUED]
                      │
            cargo keluar gudang
                      │
                [DELIVERED]
```

### Status

| Status        | Deskripsi                                                                                     |
| ------------- | --------------------------------------------------------------------------------------------- |
| `SCHEDULED`   | Flight dijadwalkan; data flight sudah diinput ke sistem sebelum kedatangan.                   |
| `ARRIVED`     | Pesawat telah mendarat dan serah terima cargo dari Ground Handling telah dilakukan.           |
| `BREAKDOWN`   | Cargo dibreakdown per SMU/MAWB; data jumlah koli dan berat aktual tercatat.                  |
| `STORED`      | Cargo telah ditempatkan di lokasi storage gudang; lokasi tercatat dalam sistem.               |
| `ON_HOLD`     | **[Status Eksplisit]** Cargo ditahan — tidak bisa lanjut ke invoice/DO/release sampai dilepas. |
| `INVOICED`    | **[Baru]** Invoice biaya storage & handling sudah diterbitkan; menunggu pembayaran.           |
| `PAID`        | **[Baru]** Invoice sudah dibayar; cargo siap dibuatkan DO.                                    |
| `DO_ISSUED`   | Delivery Order diterbitkan setelah invoice terbayar.                                          |
| `DELIVERED`   | Cargo telah keluar gudang; penerima menandatangani bukti serah terima.                       |
| `SHORTLANDED` | Cargo pada manifest tidak ditemukan secara fisik; laporan irregularity dibuat.               |
| `DAMAGED`     | Cargo ditemukan dalam kondisi rusak saat breakdown; laporan damage dibuat.                    |

### Transisi Status

#### T1: SCHEDULED → ARRIVED

| Atribut       | Detail                                                                                     |
| ------------- | ------------------------------------------------------------------------------------------ |
| **Event**     | Serah terima cargo dan dokumen dari Ground Handling selesai                                |
| **Role**      | `acceptance_checker`                                                                       |
| **Aksi**      | Sistem mencatat ATA (Actual Time of Arrival), nama GHA, petugas penerima, nomor bukti     |
| **Prasyarat** | Flight terdaftar; data manifest tersedia                                                   |

#### T2: ARRIVED → BREAKDOWN

| Atribut       | Detail                                                                                         |
| ------------- | ---------------------------------------------------------------------------------------------- |
| **Event**     | Checker menginput breakdown checklist per SMU                                                  |
| **Role**      | `acceptance_checker`                                                                           |
| **Aksi**      | Sistem generate nomor breakdown; pcs & weight aktual dicatat; selisih dengan manifest dihitung |
| **Prasyarat** | Status `ARRIVED`; data manifest flight tersedia sebagai referensi                             |

#### T3: BREAKDOWN → STORED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Storage checker mencatat lokasi cargo di gudang                                              |
| **Role**      | `storage_checker`                                                                            |
| **Aksi**      | Lokasi, pcs, dan tanggal masuk storage dicatat; stock incoming bertambah                    |
| **Prasyarat** | Status `BREAKDOWN`; pcs lokasi tidak melebihi pcs aktual breakdown; cargo **TIDAK** `ON_HOLD` |

#### T3a: * → ON_HOLD (dari status manapun kecuali DELIVERED)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Supervisor/instansi menahan cargo (sengketa, dokumen bermasalah, permintaan Bea Cukai, dll) |
| **Role**      | `supervisor`, `admin`                                                                        |
| **Aksi**      | Status sebelum hold dicatat di `previous_status`; semua transisi lanjutan DIBLOKIR          |
| **Prasyarat** | Cargo belum `DELIVERED`; alasan hold wajib diisi                                             |

#### T3b: ON_HOLD → (status sebelumnya)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Supervisor melepas hold; cargo kembali ke status sebelum ditahan                             |
| **Role**      | `supervisor`, `admin`                                                                        |
| **Aksi**      | Status dikembalikan ke `previous_status`; alasan release dicatat; histori tersimpan          |
| **Prasyarat** | Alasan release wajib diisi; status saat ini `ON_HOLD`                                        |

#### T4: STORED → INVOICED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Kasir membuat invoice berdasarkan data cargo (biaya storage, handling, admin)                 |
| **Role**      | `cashier`                                                                                    |
| **Aksi**      | Biaya dihitung dari tariff master; storage days dihitung otomatis; nomor invoice di-generate  |
| **Prasyarat** | Status `STORED`; cargo **TIDAK** `ON_HOLD`; data consignee tersedia                          |

#### T5: INVOICED → PAID

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Kasir mengkonfirmasi pembayaran invoice                                                      |
| **Role**      | `cashier`                                                                                    |
| **Aksi**      | Metode bayar, nominal, dan waktu dicatat; status invoice berubah ke PAID                     |
| **Prasyarat** | Invoice berstatus `UNPAID`; nominal bayar >= total invoice (atau approval kredit)             |

#### T6: PAID → DO_ISSUED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Document staff menerbitkan Delivery Order setelah invoice terbayar                           |
| **Role**      | `document_staff`                                                                             |
| **Aksi**      | Nomor D/O di-generate; checklist dokumen (MAWB, HAWB, KTP, surat kuasa) diverifikasi       |
| **Prasyarat** | Invoice berstatus `PAID`; dokumen wajib consignee sudah lengkap; cargo **TIDAK** `ON_HOLD`  |

#### T7: DO_ISSUED → DELIVERED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Delivery checker memvalidasi dan melepas cargo keluar gudang                                 |
| **Role**      | `delivery_checker`                                                                           |
| **Aksi**      | Pcs keluar dicatat; nama penerima, ID, kendaraan dicatat; status stock berkurang            |
| **Prasyarat** | D/O berstatus issued; invoice sudah PAID; cargo **TIDAK** `ON_HOLD`                         |

#### T8: BREAKDOWN → SHORTLANDED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Checker menemukan selisih antara pcs manifest dan pcs aktual (kekurangan)                   |
| **Role**      | `acceptance_checker`, `supervisor`                                                           |
| **Aksi**      | Laporan irregularity shortlanded di-generate; nomor laporan terbentuk otomatis              |
| **Prasyarat** | Selisih pcs aktual < pcs manifest terdeteksi oleh sistem                                    |

#### T9: BREAKDOWN → DAMAGED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Checker mencatat kerusakan fisik pada cargo saat breakdown                                   |
| **Role**      | `acceptance_checker`                                                                         |
| **Aksi**      | Nomor damage report di-generate; foto damage dapat diupload; status cargo berubah           |
| **Prasyarat** | Kerusakan fisik teridentifikasi saat proses breakdown                                        |

---

## Alur 3 — Import Internasional (MAU)

### Diagram Status

```
[SCHEDULED] → [ARRIVED] → [MANIFESTED] → [BREAKDOWN] → [STORED]
                                                              │
                                                        [NOA_SENT]
                                                              │
                                                        [DO_ISSUED]
                                                              │
                                                    [CUSTOMS_WAITING]
                                                              │
                                                    [CUSTOMS_CLEARED]
                                                              │
                                                         [INVOICED]
                                                              │
                                                          [PAID]
                                                              │
                                                        [RELEASED]
```

### Status

| Status             | Deskripsi                                                                                       |
| ------------------ | ----------------------------------------------------------------------------------------------- |
| `SCHEDULED`        | Flight kedatangan dijadwalkan; data airline, flight, ETA, dan origin sudah diinput.             |
| `ARRIVED`          | Pesawat mendarat; serah terima cargo dari Ground Handling selesai.                              |
| `MANIFESTED`       | Data manifest (MAWB/HAWB, pcs, weight, consignee) sudah diinput atau di-upload/parse FFM.      |
| `BREAKDOWN`        | Cargo dibreakdown; pcs & weight aktual dicocokkan dengan manifest; selisih teridentifikasi.     |
| `STORED`           | Cargo ditempatkan di lokasi storage; lokasi, pcs, dan tanggal tercatat dalam sistem.            |
| `NOA_SENT`         | Notice of Arrival sudah dibuat dan dikirimkan ke consignee atau agent.                          |
| `DO_ISSUED`        | Delivery Order sudah diterbitkan setelah dokumen consignee dinyatakan lengkap.                  |
| `CUSTOMS_WAITING`  | Dokumen customs (PIB/BC 11/SPPB) sudah diajukan; menunggu persetujuan Bea Cukai.               |
| `CUSTOMS_CLEARED`  | Bea Cukai menerbitkan SPPB/SPBM; cargo diizinkan keluar.                                       |
| `INVOICED`         | Invoice storage dan biaya lainnya sudah diterbitkan oleh kasir.                                 |
| `PAID`             | Pembayaran invoice dikonfirmasi; cargo siap direlease.                                          |
| `RELEASED`         | Cargo telah keluar gudang; delivery checker mencatat penerima dan pcs keluar.                   |

### Status Eksplisit: Hold / Bahandel

> **PENTING:** Hold / Bahandel adalah **status eksplisit** yang memblokir semua transisi lanjutan.
> Cargo yang di-hold tidak bisa dibuatkan invoice, DO, atau direlease sampai hold dilepas.

| Status      | Deskripsi                                                                                      |
| ----------- | ---------------------------------------------------------------------------------------------- |
| `ON_HOLD`   | Cargo ditahan oleh supervisor — semua transisi lanjutan DIBLOKIR sampai dilepas.              |
| `BAHANDEL`  | Cargo dalam penanganan khusus Bea Cukai (suspect, narkotika, pelanggaran kepabeanan).         |

**Aturan Hold (Status Eksplisit):**
- Hold **MENGGANTIKAN** status utama sementara; status sebelumnya dicatat di kolom `previous_status`.
- Selama `ON_HOLD` atau `BAHANDEL`: **TIDAK BISA** invoice, DO, release, atau transisi lain.
- Saat dilepas: status **dikembalikan** ke `previous_status`.
- Hanya `supervisor` atau `admin` yang dapat menandai dan melepas `ON_HOLD`.
- `BAHANDEL` dicatat oleh `document_staff` berdasarkan notifikasi Bea Cukai; release oleh `supervisor`.
- Histori hold (user, alasan, timestamp hold & release) wajib disimpan di tabel `cargo_holds`.

#### Transisi Hold (Import Internasional)

#### TH1: * → ON_HOLD (dari status manapun kecuali RELEASED)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Supervisor/instansi menahan cargo                                                            |
| **Role**      | `supervisor`, `admin`                                                                        |
| **Aksi**      | `previous_status` = status saat ini; status diubah ke `ON_HOLD`; alasan & timestamp dicatat |
| **Prasyarat** | Cargo belum `RELEASED`; alasan hold wajib diisi                                              |

#### TH2: * → BAHANDEL (dari status manapun kecuali RELEASED)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Bea Cukai mengeluarkan instruksi penahanan                                                   |
| **Role**      | `document_staff`, `supervisor`                                                               |
| **Aksi**      | `previous_status` = status saat ini; status diubah ke `BAHANDEL`; dokumen BC dilampirkan    |
| **Prasyarat** | Notifikasi resmi dari Bea Cukai tersedia; alasan wajib diisi                                 |

#### TH3: ON_HOLD / BAHANDEL → (previous_status)

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Supervisor melepas hold setelah masalah terselesaikan                                        |
| **Role**      | `supervisor`, `admin`                                                                        |
| **Aksi**      | Status dikembalikan ke `previous_status`; alasan release & timestamp dicatat                 |
| **Prasyarat** | Status saat ini `ON_HOLD` atau `BAHANDEL`; alasan release wajib diisi                        |

### Transisi Status

#### T1: SCHEDULED → ARRIVED

| Atribut       | Detail                                                                             |
| ------------- | ---------------------------------------------------------------------------------- |
| **Event**     | Serah terima cargo dan dokumen dari Ground Handling selesai                        |
| **Role**      | `acceptance_checker`                                                               |
| **Aksi**      | ATA dicatat; bukti serah terima (nomor tanda terima) di-generate; status diupdate |
| **Prasyarat** | Flight terdaftar di sistem dengan status `SCHEDULED`                               |

#### T2: ARRIVED → MANIFESTED

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Data manifest MAWB/HAWB diinput manual, upload Excel, atau parse FFM                        |
| **Role**      | `acceptance_checker`, `edi_operator`                                                        |
| **Aksi**      | Sistem menyimpan MAWB/HAWB, pcs, weight, consignee; total pcs & weight dihitung            |
| **Prasyarat** | Status `ARRIVED`; format MAWB valid                                                         |

#### T3: MANIFESTED → BREAKDOWN

| Atribut       | Detail                                                                                          |
| ------------- | ----------------------------------------------------------------------------------------------- |
| **Event**     | Acceptance checker membuat breakdown per MAWB/HAWB berdasarkan manifest                        |
| **Role**      | `acceptance_checker`                                                                            |
| **Aksi**      | Nomor breakdown di-generate; pcs & weight aktual dicatat; discrepancy dihitung otomatis        |
| **Prasyarat** | Status `MANIFESTED`; data manifest tersedia sebagai referensi                                  |

#### T4: BREAKDOWN → STORED

| Atribut       | Detail                                                                              |
| ------------- | ----------------------------------------------------------------------------------- |
| **Event**     | Storage checker mencatat lokasi cargo di gudang                                     |
| **Role**      | `storage_checker`                                                                   |
| **Aksi**      | Lokasi, pcs, tanggal, dan jenis storage dicatat; stock import bertambah             |
| **Prasyarat** | Status `BREAKDOWN`; pcs lokasi <= pcs aktual breakdown                              |

#### T5: STORED → NOA_SENT

| Atribut       | Detail                                                                                  |
| ------------- | --------------------------------------------------------------------------------------- |
| **Event**     | Document staff membuat dan mengirimkan Notice of Arrival ke consignee                   |
| **Role**      | `document_staff`                                                                        |
| **Aksi**      | Nomor NOA di-generate; data MAWB, HAWB, pcs, arrival date dimasukkan ke dokumen NOA   |
| **Prasyarat** | Status `STORED`; MAWB sudah breakdown; data consignee tersedia                         |

#### T6: NOA_SENT → DO_ISSUED

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Document staff menerbitkan Delivery Order setelah dokumen consignee dinyatakan lengkap     |
| **Role**      | `document_staff`                                                                            |
| **Aksi**      | Checklist dokumen diverifikasi; nomor D/O di-generate; status diupdate                    |
| **Prasyarat** | Dokumen wajib lengkap: copy MAWB, HAWB (jika ada), surat kuasa, KTP/ID                   |

#### T7: DO_ISSUED → CUSTOMS_WAITING

| Atribut       | Detail                                                                                  |
| ------------- | --------------------------------------------------------------------------------------- |
| **Event**     | Document staff mencatat pengajuan PIB/BC 11/Pecah PU ke Bea Cukai                      |
| **Role**      | `document_staff`                                                                        |
| **Aksi**      | Nomor PIB/BC 11 dicatat; tanggal pengajuan disimpan; status customs diupdate           |
| **Prasyarat** | D/O diterbitkan; dokumen customs siap diajukan ke CEISA Bea Cukai                      |

#### T8: CUSTOMS_WAITING → CUSTOMS_CLEARED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Bea Cukai menerbitkan SPPB/SPBM; nomor SPPB diinput ke sistem                               |
| **Role**      | `document_staff`                                                                             |
| **Aksi**      | Nomor SPPB/SPBM & tanggal dicatat; dokumen di-upload; status customs berubah ke cleared    |
| **Prasyarat** | Nomor SPPB/SPBM valid dari sistem CEISA 4.0 Bea Cukai tersedia                             |

#### T9: CUSTOMS_CLEARED → INVOICED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Kasir membuat invoice berdasarkan D/O dan data cargo                                         |
| **Role**      | `cashier`                                                                                    |
| **Aksi**      | Biaya sewa gudang, handling, dan biaya lain dihitung dari tariff master; nomor invoice dibuat |
| **Prasyarat** | Status `CUSTOMS_CLEARED`; D/O tersedia; storage duration dihitung otomatis                  |

#### T10: INVOICED → PAID

| Atribut       | Detail                                                                                    |
| ------------- | ----------------------------------------------------------------------------------------- |
| **Event**     | Kasir mengkonfirmasi pembayaran invoice                                                    |
| **Role**      | `cashier`                                                                                 |
| **Aksi**      | Metode bayar, nominal, dan waktu dicatat; status invoice berubah ke paid                  |
| **Prasyarat** | Invoice berstatus `INVOICED`; nominal bayar >= total invoice (atau ada approval kredit)  |

#### T11: PAID → RELEASED

| Atribut       | Detail                                                                                         |
| ------------- | ---------------------------------------------------------------------------------------------- |
| **Event**     | Delivery checker memvalidasi D/O, pembayaran, customs, dan lokasi; cargo dikeluarkan          |
| **Role**      | `delivery_checker`                                                                             |
| **Aksi**      | Pcs keluar dicatat; nama & ID penerima dicatat; POD/surat jalan di-generate; stock berkurang  |
| **Prasyarat** | Status `PAID`; invoice paid; customs CLEARED; tidak ada flag `ON_HOLD` aktif                  |

---

## Alur 4 — Export Internasional (MAU)

### Diagram Status

```
[ACCEPTED] → [WEIGHED] → [CWP_CREATED] → [CUSTOMS_WAITING] → [CUSTOMS_CLEARED]
                                                                       │
                                                               [PAID] → [STORED]
                                                                              │
                                                                       [BUILD_UP]
                                                                              │
                                                                  [MANIFEST_FINAL]
                                                                              │
                                                                    [HANDED_OVER]
```

### Status

| Status            | Deskripsi                                                                                       |
| ----------------- | ----------------------------------------------------------------------------------------------- |
| `ACCEPTED`        | Data MAWB/HAWB export diinput; dokumen dan packing diverifikasi; booking dikonfirmasi.          |
| `WEIGHED`         | Cargo telah ditimbang; berat aktual, volume, dan CAW tercatat dalam CWP/BTB.                    |
| `CWP_CREATED`     | CWP/BTB export diterbitkan; nomor CWP terbentuk otomatis; dokumen dapat dicetak.               |
| `CUSTOMS_WAITING` | Dokumen PEB/PEN/KTKR sudah diajukan ke Bea Cukai; menunggu persetujuan.                        |
| `CUSTOMS_CLEARED` | Customs export disetujui; status customs berubah ke approved; cargo siap lanjut.               |
| `PAID`            | Invoice export sudah dibuat dan pembayaran dikonfirmasi oleh kasir.                             |
| `STORED`          | Lokasi penimbunan cargo di gudang export sudah dicatat; cargo menunggu build-up.               |
| `BUILD_UP`        | Cargo telah di-load ke ULD/pallet/container; berat ULD dicatat.                               |
| `MANIFEST_FINAL`  | Manifest export final sudah dibuat berdasarkan data build-up; sudah di-review dan dicetak.     |
| `HANDED_OVER`     | Cargo diserahkan ke Ground Handling; dokumen handover dibuat; cargo keluar dari kendali gudang. |

### Transisi Status

#### T1: ACCEPTED → WEIGHED

| Atribut       | Detail                                                                                              |
| ------------- | --------------------------------------------------------------------------------------------------- |
| **Event**     | Acceptance checker menyelesaikan pemeriksaan packing, label, dan dokumen; cargo siap ditimbang     |
| **Role**      | `acceptance_checker`                                                                                |
| **Aksi**      | Berat gross dari timbangan direkam; pcs & kondisi packing dicatat; checklist dokumen diselesaikan  |
| **Prasyarat** | MAWB tersedia; booking status dari airline dikonfirmasi; dokumen wajib (MAWB, SLI) lengkap        |

#### T2: WEIGHED → CWP_CREATED

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Acceptance checker membuat CWP/BTB export berdasarkan berat aktual                          |
| **Role**      | `acceptance_checker`                                                                        |
| **Aksi**      | Nomor CWP/BTB di-generate; CAW dihitung (ACT-W vs Vol-W); dokumen CWP dicetak             |
| **Prasyarat** | Status `WEIGHED`; dimensi diinput untuk perhitungan volume weight                          |

#### T3: CWP_CREATED → CUSTOMS_WAITING

| Atribut       | Detail                                                                                        |
| ------------- | --------------------------------------------------------------------------------------------- |
| **Event**     | Document export staff mengajukan PEB/PEN/KTKR ke Bea Cukai                                   |
| **Role**      | `document_staff`, `edi_operator`                                                              |
| **Aksi**      | Nomor PEB/PEN/KTKR, tanggal pendaftaran, dan status diinput ke sistem; dokumen di-upload     |
| **Prasyarat** | CWP/BTB terbuat; data MAWB, shipper, destination, HS code tersedia                          |

#### T4: CUSTOMS_WAITING → CUSTOMS_CLEARED

| Atribut       | Detail                                                                                       |
| ------------- | -------------------------------------------------------------------------------------------- |
| **Event**     | Bea Cukai menyetujui PEB; nomor persetujuan export diterima                                  |
| **Role**      | `document_staff`                                                                             |
| **Aksi**      | Status customs diupdate ke approved; tanggal customs clear dicatat; cargo siap storage      |
| **Prasyarat** | Nomor PEB/persetujuan customs valid; dokumen PEB/KTKR sudah di-upload                       |

#### T5: CUSTOMS_CLEARED → PAID

| Atribut       | Detail                                                                                      |
| ------------- | ------------------------------------------------------------------------------------------- |
| **Event**     | Kasir membuat invoice export dan mengkonfirmasi pembayaran                                   |
| **Role**      | `cashier`                                                                                   |
| **Aksi**      | Invoice export dibuat berdasarkan CWP/BTB; biaya dihitung dari tariff; pembayaran dicatat  |
| **Prasyarat** | Status `CUSTOMS_CLEARED`; CWP/BTB tersedia; tariff aktif                                   |

#### T6: PAID → STORED

| Atribut       | Detail                                                                               |
| ------------- | ------------------------------------------------------------------------------------ |
| **Event**     | Storage checker mencatat lokasi penimbunan cargo export                              |
| **Role**      | `storage_checker`                                                                    |
| **Aksi**      | Lokasi, pcs, weight, jenis storage, dan tanggal dicatat; stock export bertambah     |
| **Prasyarat** | Status `PAID`; lokasi tersedia; pcs <= pcs CWP/BTB                                  |

#### T7: STORED → BUILD_UP

| Atribut       | Detail                                                                                          |
| ------------- | ----------------------------------------------------------------------------------------------- |
| **Event**     | Storage checker melakukan proses build-up cargo ke ULD/pallet sesuai planning                  |
| **Role**      | `storage_checker`, `movement_control`                                                           |
| **Aksi**      | Pcs built-up, ULD number, weight dicatat; berat ULD ditimbang; label ULD dicetak; stock turun  |
| **Prasyarat** | Status `STORED`; build-up planning tersedia; pcs built-up <= stock available                   |

#### T8: BUILD_UP → MANIFEST_FINAL

| Atribut       | Detail                                                                                         |
| ------------- | ---------------------------------------------------------------------------------------------- |
| **Event**     | Document export staff membuat dan memfinalisasi manifest export berdasarkan data build-up      |
| **Role**      | `document_staff`, `edi_operator`                                                               |
| **Aksi**      | Manifest dibuat dengan data airline, flight, ULD, MAWB/HAWB, pcs, weight; manifest dicetak    |
| **Prasyarat** | Semua cargo pada build-up sudah masuk; loading checklist diverifikasi; NOTOC dibuat jika perlu |

#### T9: MANIFEST_FINAL → HANDED_OVER

| Atribut       | Detail                                                                                            |
| ------------- | ------------------------------------------------------------------------------------------------- |
| **Event**     | Storage checker mencatat serah terima cargo export ke Ground Handling                             |
| **Role**      | `storage_checker`, `supervisor`                                                                   |
| **Aksi**      | Nama GHA, petugas penerima, waktu, ULD, total pcs & weight dicatat; handover document di-generate |
| **Prasyarat** | Manifest berstatus `MANIFEST_FINAL`; petugas GHA hadir dan menandatangani                        |

---

## Aturan Void & Reverse

### Tabel Aturan Void

| Dokumen / Entitas   | Kondisi yang Dapat di-Void                        | Role yang Berwenang                | Prasyarat Void                                                              |
| ------------------- | ------------------------------------------------- | ---------------------------------- | --------------------------------------------------------------------------- |
| CWP/BTB (Domestik)  | Sebelum invoice dibuat/dibayar                    | `acceptance_checker`, `supervisor` | Status `WEIGHED`; belum ada invoice aktif                                   |
| CWP/BTB (Export)    | Sebelum invoice atau sebelum built-up             | `supervisor`                       | Status `CWP_CREATED`; belum invoiced/paid/built-up                          |
| Invoice / OR (Out.) | Sebelum closing finance                           | `cashier`, `supervisor`            | Belum closing; alasan void wajib diisi                                      |
| Invoice (Import)    | Sebelum closing; sesudah hanya supervisor/finance | `supervisor`, `finance`            | Belum closing atau ada override; cargo belum released                       |
| Invoice (Export)    | Sebelum closing finance                           | `cashier`, `supervisor`, `finance` | Belum closing; alasan wajib; cargo status dikembalikan                      |
| Delivery Order      | Sebelum cargo released                            | `supervisor`, `document_staff`     | D/O belum dipakai release; alasan void wajib                               |
| Breakdown           | Hanya jika belum ada D/O                          | `admin`, `supervisor`              | Belum ada D/O atau invoice terkait; dilarang void jika sudah ada transaksi  |

### Aturan Umum Void

1. **Audit Trail Wajib**: Setiap void HARUS menyimpan `voided_by`, `voided_at`, dan `void_reason`.
2. **Status Tidak Bisa Di-reaktivasi**: Dokumen yang sudah `VOID` tidak dapat diubah ke status aktif kembali.
3. **Cascade Effect**: Void invoice mengembalikan status D/O; void CWP mengembalikan status ke belum bayar.
4. **Batas Waktu Void**: Setelah `closing finance`, tidak ada void kecuali oleh `supervisor` atau `finance` dengan override reason.
5. **Reverse Build-Up (Offload)**: Cargo offload bukan void; cargo dikembalikan ke status `STORED` dengan catatan alasan offload melalui aksi Offload khusus.

---

## Implementasi di Laravel

### 1. Status Constants (PHP Enum)

```php
<?php

namespace App\Enums;

/**
 * Enum untuk status cargo pada alur Domestik Outgoing (CWP/BTB).
 */
enum CwpStatus: string
{
    case DRAFT      = 'draft';
    case WEIGHED    = 'weighed';
    case PAID       = 'paid';
    case STORED     = 'stored';
    case DISPATCHED = 'dispatched';
    case VOID       = 'void';

    /**
     * Mengembalikan daftar status terminal yang tidak dapat bertransisi lagi.
     *
     * @return array<self>
     */
    public static function terminalStatuses(): array
    {
        return [self::DISPATCHED, self::VOID];
    }

    /**
     * Menentukan apakah status ini merupakan status terminal.
     *
     * @return bool
     */
    public function isTerminal(): bool
    {
        return in_array($this, self::terminalStatuses(), true);
    }
}

/**
 * Enum untuk status cargo pada alur Import Internasional (MAU).
 */
enum ImportCargoStatus: string
{
    case SCHEDULED        = 'scheduled';
    case ARRIVED          = 'arrived';
    case MANIFESTED       = 'manifested';
    case BREAKDOWN        = 'breakdown';
    case STORED           = 'stored';
    case ON_HOLD          = 'on_hold';       // Status eksplisit — blokir semua transisi
    case BAHANDEL         = 'bahandel';      // Status eksplisit Bea Cukai
    case NOA_SENT         = 'noa_sent';
    case DO_ISSUED        = 'do_issued';
    case CUSTOMS_WAITING  = 'customs_waiting';
    case CUSTOMS_CLEARED  = 'customs_cleared';
    case INVOICED         = 'invoiced';
    case PAID             = 'paid';
    case RELEASED         = 'released';
}

/**
 * Enum untuk status cargo pada alur Domestik Incoming.
 * Konfirmasi: Invoice harus terbit sebelum DO bisa diterbitkan.
 */
enum IncomingCargoStatus: string
{
    case SCHEDULED    = 'scheduled';
    case ARRIVED      = 'arrived';
    case BREAKDOWN    = 'breakdown';
    case STORED       = 'stored';
    case ON_HOLD      = 'on_hold';       // Status eksplisit — blokir semua transisi
    case INVOICED     = 'invoiced';      // Invoice terbit dulu
    case PAID         = 'paid';          // Invoice dibayar
    case DO_ISSUED    = 'do_issued';     // DO baru bisa terbit setelah PAID
    case DELIVERED    = 'delivered';
    case SHORTLANDED  = 'shortlanded';
    case DAMAGED      = 'damaged';
}

/**
 * Enum untuk status cargo pada alur Export Internasional (MAU).
 */
enum ExportCargoStatus: string
{
    case ACCEPTED         = 'accepted';
    case WEIGHED          = 'weighed';
    case CWP_CREATED      = 'cwp_created';
    case CUSTOMS_WAITING  = 'customs_waiting';
    case CUSTOMS_CLEARED  = 'customs_cleared';
    case PAID             = 'paid';
    case STORED           = 'stored';
    case BUILD_UP         = 'build_up';
    case MANIFEST_FINAL   = 'manifest_final';
    case HANDED_OVER      = 'handed_over';
}
```

### 2. Validasi Transisi di Action Class

```php
<?php

namespace App\Actions\Import;

use App\Models\ImportCargo;
use App\Enums\ImportCargoStatus;
use App\Events\CargoStatusChanged;
use Illuminate\Validation\ValidationException;

/**
 * Action untuk memproses release cargo import.
 *
 * Memvalidasi prasyarat:
 * - Status harus PAID
 * - Customs harus CLEARED
 * - Tidak ada flag ON_HOLD aktif
 */
class ReleaseCargoImportAction
{
    /**
     * Eksekusi proses release cargo import.
     *
     * @param  ImportCargo  $cargo  Entitas cargo yang akan direlease.
     * @param  array        $data   Data release: pcs_released, receiver_name, receiver_id.
     * @return ImportCargo
     *
     * @throws ValidationException Jika prasyarat tidak terpenuhi.
     */
    public function __invoke(ImportCargo $cargo, array $data): ImportCargo
    {
        $fromStatus = $cargo->status;

        if ($cargo->status !== ImportCargoStatus::PAID) {
            throw ValidationException::withMessages([
                'status' => "Cargo harus berstatus PAID. Status saat ini: {$cargo->status->value}",
            ]);
        }

        if ($cargo->is_on_hold) {
            throw ValidationException::withMessages([
                'hold' => 'Cargo sedang dalam status HOLD. Harap lepaskan hold terlebih dahulu.',
            ]);
        }

        if ($cargo->customs_status !== 'cleared') {
            throw ValidationException::withMessages([
                'customs' => 'Customs clearance belum selesai. SPPB/SPBM belum diinput.',
            ]);
        }

        $cargo->update([
            'status'         => ImportCargoStatus::RELEASED,
            'released_at'    => now(),
            'released_by'    => auth()->id(),
            'receiver_name'  => $data['receiver_name'],
            'receiver_id_no' => $data['receiver_id'],
            'pcs_released'   => $data['pcs_released'],
        ]);

        CargoStatusChanged::dispatch($cargo->fresh(), $fromStatus, ImportCargoStatus::RELEASED);

        return $cargo->fresh();
    }
}
```

### 3. Event & Listener Pattern

```php
<?php

// app/Events/CargoStatusChanged.php
namespace App\Events;

use App\Models\ImportCargo;
use App\Enums\ImportCargoStatus;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event yang di-dispatch setiap kali status cargo berubah.
 */
class CargoStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly ImportCargo $cargo,
        public readonly ImportCargoStatus $from,
        public readonly ImportCargoStatus $to,
    ) {}
}

// app/Listeners/LogCargoStatusChange.php
namespace App\Listeners;

use App\Events\CargoStatusChanged;
use App\Models\CargoStatusLog;

/**
 * Listener untuk mencatat setiap perubahan status cargo ke audit log.
 */
class LogCargoStatusChange
{
    /**
     * @param  CargoStatusChanged  $event
     * @return void
     */
    public function handle(CargoStatusChanged $event): void
    {
        CargoStatusLog::create([
            'cargo_id'    => $event->cargo->id,
            'from_status' => $event->from->value,
            'to_status'   => $event->to->value,
            'changed_by'  => auth()->id(),
            'changed_at'  => now(),
        ]);
    }
}

// Daftarkan di app/Providers/EventServiceProvider.php:
// protected $listen = [
//     \App\Events\CargoStatusChanged::class => [
//         \App\Listeners\LogCargoStatusChange::class,
//         \App\Listeners\NotifyConsigneeOnNOA::class,
//     ],
// ];
```

### 4. Kolom Database untuk Status

```sql
-- Kolom status utama
`status`           VARCHAR(30) NOT NULL DEFAULT 'draft',

-- Hold/Bahandel sebagai STATUS EKSPLISIT (bukan sub-status)
-- Saat cargo di-hold, status utama berubah ke 'on_hold' atau 'bahandel'
-- Status sebelumnya disimpan agar bisa dikembalikan saat release
`previous_status`  VARCHAR(30) NULL,     -- status sebelum di-hold (untuk restore saat release)
`hold_reason`      TEXT        NULL,
`held_by`          BIGINT      NULL REFERENCES users(id),
`held_at`          TIMESTAMP   NULL,
`hold_released_by` BIGINT      NULL REFERENCES users(id),
`hold_released_at` TIMESTAMP   NULL,
`hold_release_reason` TEXT     NULL,

-- Kolom void
`void_reason`  TEXT        NULL,
`voided_by`    BIGINT      NULL REFERENCES users(id),
`voided_at`    TIMESTAMP   NULL,

-- Audit trail standar
`created_by`   BIGINT      NOT NULL REFERENCES users(id),
`updated_by`   BIGINT      NULL     REFERENCES users(id),
`created_at`   TIMESTAMP   NOT NULL,
`updated_at`   TIMESTAMP   NOT NULL
```

---

*Dokumen ini dibuat berdasarkan user story WMS dan SOP operasional gudang MAU.*
*Versi: 1.1 | Tanggal: 2026-07-04*

**Changelog v1.1:**
- Domestik Incoming: Tambah status `INVOICED` dan `PAID` sebelum `DO_ISSUED` — invoice wajib terbit & dibayar sebelum DO
- Hold/Bahandel: Diubah dari sub-status paralel menjadi **status eksplisit** yang memblokir semua transisi
- Tambah kolom `previous_status` untuk menyimpan status sebelum di-hold (restore saat release)
- Tambah PHP Enum `IncomingCargoStatus` untuk alur domestik incoming
- Konfirmasi: NOA wajib sebelum DO (Import Intl) — sudah sesuai di v1.0
- Konfirmasi: Export customs cleared → paid (tetap) — sudah sesuai di v1.0
