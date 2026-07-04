❓ 4 Hal yang Perlu Dikonfirmasi Sebelum Coding
IMPORTANT

Mohon jawab 4 poin ini agar state machine & RBAC benar-benar sesuai SOP perusahaan:

Urutan NOA vs DO (Import) — Di dokumen: STORED → NOA_SENT → DO_ISSUED. Apakah DO bisa diterbitkan sebelum NOA dikirim? Atau wajib NOA dulu baru bisa DO?

Export: Customs sebelum atau sesudah bayar? — Di dokumen: CUSTOMS_CLEARED → PAID. Beberapa gudang menerapkan PAID → CUSTOMS. Mana yang berlaku di perusahaan Anda?

Status Bahandel/Hold — Saat ini Hold adalah sub-status paralel (tidak memblokir status utama). Apakah perlu menjadi status eksplisit yang memblokir transisi lain sampai di-release?

Cashier Domestik Incoming — Alur incoming domestik saat ini: DO_ISSUED → DELIVERED tanpa step INVOICED. Apakah consignee harus bayar dulu sebelum DO diterbitkan, atau DO terbit dulu baru invoice menyusul?

jawab :

1. NOA dulu baru bisa generate DO
2. Custom cleared dulu
3. ya, jadikan status eksplisit
4. invoice harus terbit dulu baru DO
