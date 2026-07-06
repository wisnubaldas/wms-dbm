<?php

return [
    'sidebar' => [
        [
            'menu_label' => 'Dashboard',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'Dashboard Operasional Harian',
                    'icon' => 'ti-circle',
                    'route_name' => 'dashboard.dashboard.operasional.harian',
                    'url' => '/dashboard/dashboard/operasional/harian'
                ],
                [
                    'title' => 'Monitoring Cargo Masuk',
                    'icon' => 'ti-circle',
                    'route_name' => 'dashboard.monitoring.cargo.masuk',
                    'url' => '/dashboard/monitoring/cargo/masuk'
                ],
                [
                    'title' => 'Monitoring Cargo Keluar',
                    'icon' => 'ti-circle',
                    'route_name' => 'dashboard.monitoring.cargo.keluar',
                    'url' => '/dashboard/monitoring/cargo/keluar'
                ],
                [
                    'title' => 'Monitoring Unpaid',
                    'icon' => 'ti-circle',
                    'route_name' => 'dashboard.monitoring.unpaid',
                    'url' => '/dashboard/monitoring/unpaid'
                ],
                [
                    'title' => 'Monitoring Stock Gudang',
                    'icon' => 'ti-circle',
                    'route_name' => 'dashboard.monitoring.stock.gudang',
                    'url' => '/dashboard/monitoring/stock/gudang'
                ]
            ]
        ],
        [
            'menu_label' => 'International',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'Import',
                    'icon' => 'ti-plane-arrival',
                    'children' => [
                        [
                            'title' => 'Flight & Manifest',
                            'children' => [
                                [
                                    'title' => 'Input Flight Arrival',
                                    'route_name' => 'international.import.flight.and.manifest.input.flight.arrival',
                                    'url' => '/international/import/flight/and/manifest/input/flight/arrival'
                                ],
                                [
                                    'title' => 'Input Manifest Import',
                                    'route_name' => 'international.import.flight.and.manifest.input.manifest.import',
                                    'url' => '/international/import/flight/and/manifest/input/manifest/import'
                                ],
                                [
                                    'title' => 'Upload Manifest Excel/PDF',
                                    'route_name' => 'international.import.flight.and.manifest.upload.manifest.excel.pdf',
                                    'url' => '/international/import/flight/and/manifest/upload/manifest/excel/pdf'
                                ],
                                [
                                    'title' => 'Parse FFM Import',
                                    'route_name' => 'international.import.flight.and.manifest.parse.ffm.import',
                                    'url' => '/international/import/flight/and/manifest/parse/ffm/import'
                                ]
                            ],
                            'route_name' => 'international.import.flight.and.manifest.input.flight.arrival',
                            'active_pattern' => 'international.import.flight.and.manifest.input.flight.*'
                        ],
                        [
                            'title' => 'Receiving & Breakdown',
                            'children' => [
                                [
                                    'title' => 'Serah Terima Cargo & Dokumen',
                                    'route_name' => 'international.import.receiving.and.breakdown.serah.terima.cargo.and.dokumen',
                                    'url' => '/international/import/receiving/and/breakdown/serah/terima/cargo/and/dokumen'
                                ],
                                [
                                    'title' => 'Breakdown Cargo per Flight',
                                    'route_name' => 'international.import.receiving.and.breakdown.breakdown.cargo.per.flight',
                                    'url' => '/international/import/receiving/and/breakdown/breakdown/cargo/per/flight'
                                ],
                                [
                                    'title' => 'Validasi Fisik Cargo vs Manifest',
                                    'route_name' => 'international.import.receiving.and.breakdown.validasi.fisik.cargo.vs.manifest',
                                    'url' => '/international/import/receiving/and/breakdown/validasi/fisik/cargo/vs/manifest'
                                ],
                                [
                                    'title' => 'Input ULD / Cart / Pallet',
                                    'route_name' => 'international.import.receiving.and.breakdown.input.uld.cart.pallet',
                                    'url' => '/international/import/receiving/and/breakdown/input/uld/cart/pallet'
                                ],
                                [
                                    'title' => 'Cargo Damage Report',
                                    'route_name' => 'international.import.receiving.and.breakdown.cargo.damage.report',
                                    'url' => '/international/import/receiving/and/breakdown/cargo/damage/report'
                                ],
                                [
                                    'title' => 'Irregularity Report',
                                    'route_name' => 'international.import.receiving.and.breakdown.irregularity.report',
                                    'url' => '/international/import/receiving/and/breakdown/irregularity/report'
                                ]
                            ],
                            'route_name' => 'international.import.receiving.and.breakdown.serah.terima.cargo.and.dokumen',
                            'active_pattern' => 'international.import.receiving.and.breakdown.serah.terima.cargo.and.*'
                        ],
                        [
                            'title' => 'Storage & Location',
                            'children' => [
                                [
                                    'title' => 'Input Lokasi Cargo Import',
                                    'route_name' => 'international.import.storage.and.location.input.lokasi.cargo.import',
                                    'url' => '/international/import/storage/and/location/input/lokasi/cargo/import'
                                ],
                                [
                                    'title' => 'Relokasi Cargo',
                                    'route_name' => 'international.import.storage.and.location.relokasi.cargo',
                                    'url' => '/international/import/storage/and/location/relokasi/cargo'
                                ],
                                [
                                    'title' => 'Cari Lokasi Cargo',
                                    'route_name' => 'international.import.storage.and.location.cari.lokasi.cargo',
                                    'url' => '/international/import/storage/and/location/cari/lokasi/cargo'
                                ],
                                [
                                    'title' => 'Stock Report Import',
                                    'route_name' => 'international.import.storage.and.location.stock.report.import',
                                    'url' => '/international/import/storage/and/location/stock/report/import'
                                ],
                                [
                                    'title' => 'Stock Opname Import',
                                    'route_name' => 'international.import.storage.and.location.stock.opname.import',
                                    'url' => '/international/import/storage/and/location/stock/opname/import'
                                ],
                                [
                                    'title' => 'Cargo Hold / Bahandel',
                                    'route_name' => 'international.import.storage.and.location.cargo.hold.bahandel',
                                    'url' => '/international/import/storage/and/location/cargo/hold/bahandel'
                                ]
                            ],
                            'route_name' => 'international.import.storage.and.location.input.lokasi.cargo.import',
                            'active_pattern' => 'international.import.storage.and.location.input.lokasi.cargo.*'
                        ],
                        [
                            'title' => 'Document Process & Customs',
                            'children' => [
                                [
                                    'title' => 'Notice of Arrival',
                                    'route_name' => 'international.import.document.process.and.customs.notice.of.arrival',
                                    'url' => '/international/import/document/process/and/customs/notice/of/arrival'
                                ],
                                [
                                    'title' => 'Pengiriman NOA',
                                    'route_name' => 'international.import.document.process.and.customs.pengiriman.noa',
                                    'url' => '/international/import/document/process/and/customs/pengiriman/noa'
                                ],
                                [
                                    'title' => 'Checklist Dokumen Import',
                                    'route_name' => 'international.import.document.process.and.customs.checklist.dokumen.import',
                                    'url' => '/international/import/document/process/and/customs/checklist/dokumen/import'
                                ],
                                [
                                    'title' => 'Pecah PU',
                                    'route_name' => 'international.import.document.process.and.customs.pecah.pu',
                                    'url' => '/international/import/document/process/and/customs/pecah/pu'
                                ],
                                [
                                    'title' => 'Input SPPB / SPBM',
                                    'route_name' => 'international.import.document.process.and.customs.input.sppb.spbm',
                                    'url' => '/international/import/document/process/and/customs/input/sppb/spbm'
                                ],
                                [
                                    'title' => 'Upload Dokumen Import',
                                    'route_name' => 'international.import.document.process.and.customs.upload.dokumen.import',
                                    'url' => '/international/import/document/process/and/customs/upload/dokumen/import'
                                ]
                            ],
                            'route_name' => 'international.import.document.process.and.customs.notice.of.arrival',
                            'active_pattern' => 'international.import.document.process.and.customs.notice.of.*'
                        ],
                        [
                            'title' => 'Delivery Order',
                            'children' => [
                                [
                                    'title' => 'Buat Delivery Order',
                                    'route_name' => 'international.import.delivery.order.buat.delivery.order',
                                    'url' => '/international/import/delivery/order/buat/delivery/order'
                                ],
                                [
                                    'title' => 'Monitoring Delivery Order',
                                    'route_name' => 'international.import.delivery.order.monitoring.delivery.order',
                                    'url' => '/international/import/delivery/order/monitoring/delivery/order'
                                ],
                                [
                                    'title' => 'Void Delivery Order',
                                    'route_name' => 'international.import.delivery.order.void.delivery.order',
                                    'url' => '/international/import/delivery/order/void/delivery/order'
                                ]
                            ],
                            'route_name' => 'international.import.delivery.order.buat.delivery.order',
                            'active_pattern' => 'international.import.delivery.order.buat.delivery.*'
                        ],
                        [
                            'title' => 'Cashier Import',
                            'children' => [
                                [
                                    'title' => 'Buat Invoice Import',
                                    'route_name' => 'international.import.cashier.import.buat.invoice.import',
                                    'url' => '/international/import/cashier/import/buat/invoice/import'
                                ],
                                [
                                    'title' => 'Konfirmasi Pembayaran',
                                    'route_name' => 'international.import.cashier.import.konfirmasi.pembayaran',
                                    'url' => '/international/import/cashier/import/konfirmasi/pembayaran'
                                ],
                                [
                                    'title' => 'Rekap Invoice Import per Shift',
                                    'route_name' => 'international.import.cashier.import.rekap.invoice.import.per.shift',
                                    'url' => '/international/import/cashier/import/rekap/invoice/import/per/shift'
                                ],
                                [
                                    'title' => 'Void Invoice Import',
                                    'route_name' => 'international.import.cashier.import.void.invoice.import',
                                    'url' => '/international/import/cashier/import/void/invoice/import'
                                ]
                            ],
                            'route_name' => 'international.import.cashier.import.buat.invoice.import',
                            'active_pattern' => 'international.import.cashier.import.buat.invoice.*'
                        ],
                        [
                            'title' => 'Cargo Release',
                            'children' => [
                                [
                                    'title' => 'Release Cargo Import',
                                    'route_name' => 'international.import.cargo.release.release.cargo.import',
                                    'url' => '/international/import/cargo/release/release/cargo/import'
                                ],
                                [
                                    'title' => 'Proof of Delivery / Surat Jalan',
                                    'route_name' => 'international.import.cargo.release.proof.of.delivery.surat.jalan',
                                    'url' => '/international/import/cargo/release/proof/of/delivery/surat/jalan'
                                ],
                                [
                                    'title' => 'Cargo Out Report Import',
                                    'route_name' => 'international.import.cargo.release.cargo.out.report.import',
                                    'url' => '/international/import/cargo/release/cargo/out/report/import'
                                ],
                                [
                                    'title' => 'Rush Handling Import',
                                    'route_name' => 'international.import.cargo.release.rush.handling.import',
                                    'url' => '/international/import/cargo/release/rush/handling/import'
                                ]
                            ],
                            'route_name' => 'international.import.cargo.release.release.cargo.import',
                            'active_pattern' => 'international.import.cargo.release.release.cargo.*'
                        ],
                        [
                            'title' => 'Report Import',
                            'children' => [
                                [
                                    'title' => 'Breakdown Report',
                                    'route_name' => 'international.import.report.import.breakdown.report',
                                    'url' => '/international/import/report/import/breakdown/report'
                                ],
                                [
                                    'title' => 'Stock Report',
                                    'route_name' => 'international.import.report.import.stock.report',
                                    'url' => '/international/import/report/import/stock/report'
                                ],
                                [
                                    'title' => 'Cargo Damage Report',
                                    'route_name' => 'international.import.report.import.cargo.damage.report',
                                    'url' => '/international/import/report/import/cargo/damage/report'
                                ],
                                [
                                    'title' => 'Irregularity Report',
                                    'route_name' => 'international.import.report.import.irregularity.report',
                                    'url' => '/international/import/report/import/irregularity/report'
                                ],
                                [
                                    'title' => 'Delivery Order Report',
                                    'route_name' => 'international.import.report.import.delivery.order.report',
                                    'url' => '/international/import/report/import/delivery/order/report'
                                ],
                                [
                                    'title' => 'Invoice Report',
                                    'route_name' => 'international.import.report.import.invoice.report',
                                    'url' => '/international/import/report/import/invoice/report'
                                ],
                                [
                                    'title' => 'Cargo Out Report',
                                    'route_name' => 'international.import.report.import.cargo.out.report',
                                    'url' => '/international/import/report/import/cargo/out/report'
                                ]
                            ],
                            'route_name' => 'international.import.report.import.breakdown.report',
                            'active_pattern' => 'international.import.report.import.breakdown.*'
                        ]
                    ]
                ],
                [
                    'title' => 'Eksport',
                    'icon' => 'ti-plane-departure',
                    'children' => [
                        [
                            'title' => 'Booking & Acceptance',
                            'children' => [
                                [
                                    'title' => 'Input Booking Status MAWB / HAWB',
                                    'route_name' => 'international.eksport.booking.and.acceptance.input.booking.status.mawb.hawb',
                                    'url' => '/international/eksport/booking/and/acceptance/input/booking/status/mawb/hawb'
                                ],
                                [
                                    'title' => 'Acceptance Approval Export',
                                    'route_name' => 'international.eksport.booking.and.acceptance.acceptance.approval.export',
                                    'url' => '/international/eksport/booking/and/acceptance/acceptance/approval/export'
                                ],
                                [
                                    'title' => 'Validasi Dokumen Export',
                                    'route_name' => 'international.eksport.booking.and.acceptance.validasi.dokumen.export',
                                    'url' => '/international/eksport/booking/and/acceptance/validasi/dokumen/export'
                                ],
                                [
                                    'title' => 'Validasi Isi Kiriman & Special Handling',
                                    'route_name' => 'international.eksport.booking.and.acceptance.validasi.isi.kiriman.and.special.handling',
                                    'url' => '/international/eksport/booking/and/acceptance/validasi/isi/kiriman/and/special/handling'
                                ]
                            ],
                            'route_name' => 'international.eksport.booking.and.acceptance.input.booking.status.mawb.hawb',
                            'active_pattern' => 'international.eksport.booking.and.acceptance.input.booking.status.mawb.*'
                        ],
                        [
                            'title' => 'Weighing / BTB / CWP',
                            'children' => [
                                [
                                    'title' => 'Input CWP / BTB Export',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.input.cwp.btb.export',
                                    'url' => '/international/eksport/weighing/btb/cwp/input/cwp/btb/export'
                                ],
                                [
                                    'title' => 'Integrasi Timbangan',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.integrasi.timbangan',
                                    'url' => '/international/eksport/weighing/btb/cwp/integrasi/timbangan'
                                ],
                                [
                                    'title' => 'Perhitungan ACT-W / Volume / CAW',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.perhitungan.act.w.volume.caw',
                                    'url' => '/international/eksport/weighing/btb/cwp/perhitungan/act/w/volume/caw'
                                ],
                                [
                                    'title' => 'Cetak CWP / BTB Export',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.cetak.cwp.btb.export',
                                    'url' => '/international/eksport/weighing/btb/cwp/cetak/cwp/btb/export'
                                ],
                                [
                                    'title' => 'Report CWP Export',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.report.cwp.export',
                                    'url' => '/international/eksport/weighing/btb/cwp/report/cwp/export'
                                ],
                                [
                                    'title' => 'Void CWP / BTB Export',
                                    'route_name' => 'international.eksport.weighing.btb.cwp.void.cwp.btb.export',
                                    'url' => '/international/eksport/weighing/btb/cwp/void/cwp/btb/export'
                                ]
                            ],
                            'route_name' => 'international.eksport.weighing.btb.cwp.input.cwp.btb.export',
                            'active_pattern' => 'international.eksport.weighing.btb.cwp.input.cwp.btb.*'
                        ],
                        [
                            'title' => 'Document & Customs Export',
                            'children' => [
                                [
                                    'title' => 'Checklist Dokumen Export',
                                    'route_name' => 'international.eksport.document.and.customs.export.checklist.dokumen.export',
                                    'url' => '/international/eksport/document/and/customs/export/checklist/dokumen/export'
                                ],
                                [
                                    'title' => 'Upload MAWB / HAWB',
                                    'route_name' => 'international.eksport.document.and.customs.export.upload.mawb.hawb',
                                    'url' => '/international/eksport/document/and/customs/export/upload/mawb/hawb'
                                ],
                                [
                                    'title' => 'Upload PEB',
                                    'route_name' => 'international.eksport.document.and.customs.export.upload.peb',
                                    'url' => '/international/eksport/document/and/customs/export/upload/peb'
                                ],
                                [
                                    'title' => 'Upload Invoice & Packing List',
                                    'route_name' => 'international.eksport.document.and.customs.export.upload.invoice.and.packing.list',
                                    'url' => '/international/eksport/document/and/customs/export/upload/invoice/and/packing/list'
                                ],
                                [
                                    'title' => 'Customs Clearance Export',
                                    'route_name' => 'international.eksport.document.and.customs.export.customs.clearance.export',
                                    'url' => '/international/eksport/document/and/customs/export/customs/clearance/export'
                                ],
                                [
                                    'title' => 'Document Attachment',
                                    'route_name' => 'international.eksport.document.and.customs.export.document.attachment',
                                    'url' => '/international/eksport/document/and/customs/export/document/attachment'
                                ]
                            ],
                            'route_name' => 'international.eksport.document.and.customs.export.checklist.dokumen.export',
                            'active_pattern' => 'international.eksport.document.and.customs.export.checklist.dokumen.*'
                        ],
                        [
                            'title' => 'Cashier Export',
                            'children' => [
                                [
                                    'title' => 'Buat Invoice Export',
                                    'route_name' => 'international.eksport.cashier.export.buat.invoice.export',
                                    'url' => '/international/eksport/cashier/export/buat/invoice/export'
                                ],
                                [
                                    'title' => 'Konfirmasi Pembayaran Export',
                                    'route_name' => 'international.eksport.cashier.export.konfirmasi.pembayaran.export',
                                    'url' => '/international/eksport/cashier/export/konfirmasi/pembayaran/export'
                                ],
                                [
                                    'title' => 'Rekap Invoice Export per Shift',
                                    'route_name' => 'international.eksport.cashier.export.rekap.invoice.export.per.shift',
                                    'url' => '/international/eksport/cashier/export/rekap/invoice/export/per/shift'
                                ],
                                [
                                    'title' => 'Void Invoice Export',
                                    'route_name' => 'international.eksport.cashier.export.void.invoice.export',
                                    'url' => '/international/eksport/cashier/export/void/invoice/export'
                                ]
                            ],
                            'route_name' => 'international.eksport.cashier.export.buat.invoice.export',
                            'active_pattern' => 'international.eksport.cashier.export.buat.invoice.*'
                        ],
                        [
                            'title' => 'Storage Export',
                            'children' => [
                                [
                                    'title' => 'Stock Report Export Siap Build-Up',
                                    'route_name' => 'international.eksport.storage.export.stock.report.export.siap.build.up',
                                    'url' => '/international/eksport/storage/export/stock/report/export/siap/build/up'
                                ],
                                [
                                    'title' => 'Input Lokasi Penimbunan Export',
                                    'route_name' => 'international.eksport.storage.export.input.lokasi.penimbunan.export',
                                    'url' => '/international/eksport/storage/export/input/lokasi/penimbunan/export'
                                ],
                                [
                                    'title' => 'Cari Cargo Export',
                                    'route_name' => 'international.eksport.storage.export.cari.cargo.export',
                                    'url' => '/international/eksport/storage/export/cari/cargo/export'
                                ],
                                [
                                    'title' => 'Monitoring Cargo Ready Export',
                                    'route_name' => 'international.eksport.storage.export.monitoring.cargo.ready.export',
                                    'url' => '/international/eksport/storage/export/monitoring/cargo/ready/export'
                                ]
                            ],
                            'route_name' => 'international.eksport.storage.export.stock.report.export.siap.build.up',
                            'active_pattern' => 'international.eksport.storage.export.stock.report.export.siap.build.*'
                        ],
                        [
                            'title' => 'Build-Up, ULD & Manifest',
                            'children' => [
                                [
                                    'title' => 'Build-Up Planning',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.build.up.planning',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/build/up/planning'
                                ],
                                [
                                    'title' => 'Pilih Cargo untuk Build-Up',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.pilih.cargo.untuk.build.up',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/pilih/cargo/untuk/build/up'
                                ],
                                [
                                    'title' => 'Input ULD / Cart / Pallet',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.input.uld.cart.pallet',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/input/uld/cart/pallet'
                                ],
                                [
                                    'title' => 'Generate Build-Up Number',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.generate.build.up.number',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/generate/build/up/number'
                                ],
                                [
                                    'title' => 'Build-Up Report',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.build.up.report',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/build/up/report'
                                ],
                                [
                                    'title' => 'Cargo Offload Export',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.cargo.offload.export',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/cargo/offload/export'
                                ],
                                [
                                    'title' => 'Manifest Flight / FFM',
                                    'route_name' => 'international.eksport.build.up.uld.and.manifest.manifest.flight.ffm',
                                    'url' => '/international/eksport/build/up/uld/and/manifest/manifest/flight/ffm'
                                ]
                            ],
                            'route_name' => 'international.eksport.build.up.uld.and.manifest.build.up.planning',
                            'active_pattern' => 'international.eksport.build.up.uld.and.manifest.build.up.*'
                        ],
                        [
                            'title' => 'EDI Export',
                            'children' => [
                                [
                                    'title' => 'FWB',
                                    'route_name' => 'international.eksport.edi.export.fwb',
                                    'url' => '/international/eksport/edi/export/fwb'
                                ],
                                [
                                    'title' => 'FHL',
                                    'route_name' => 'international.eksport.edi.export.fhl',
                                    'url' => '/international/eksport/edi/export/fhl'
                                ],
                                [
                                    'title' => 'FFM',
                                    'route_name' => 'international.eksport.edi.export.ffm',
                                    'url' => '/international/eksport/edi/export/ffm'
                                ],
                                [
                                    'title' => 'Cargo-IMP Preview',
                                    'route_name' => 'international.eksport.edi.export.cargo.imp.preview',
                                    'url' => '/international/eksport/edi/export/cargo/imp/preview'
                                ],
                                [
                                    'title' => 'Cargo-XML Preview',
                                    'route_name' => 'international.eksport.edi.export.cargo.xml.preview',
                                    'url' => '/international/eksport/edi/export/cargo/xml/preview'
                                ],
                                [
                                    'title' => 'Send EDI / Email',
                                    'route_name' => 'international.eksport.edi.export.send.edi.email',
                                    'url' => '/international/eksport/edi/export/send/edi/email'
                                ]
                            ],
                            'route_name' => 'international.eksport.edi.export.fwb',
                            'active_pattern' => 'international.eksport.edi.export.*'
                        ],
                        [
                            'title' => 'Report Export',
                            'children' => [
                                [
                                    'title' => 'Booking Report',
                                    'route_name' => 'international.eksport.report.export.booking.report',
                                    'url' => '/international/eksport/report/export/booking/report'
                                ],
                                [
                                    'title' => 'Acceptance Report',
                                    'route_name' => 'international.eksport.report.export.acceptance.report',
                                    'url' => '/international/eksport/report/export/acceptance/report'
                                ],
                                [
                                    'title' => 'CWP / BTB Report',
                                    'route_name' => 'international.eksport.report.export.cwp.btb.report',
                                    'url' => '/international/eksport/report/export/cwp/btb/report'
                                ],
                                [
                                    'title' => 'Stock Export Report',
                                    'route_name' => 'international.eksport.report.export.stock.export.report',
                                    'url' => '/international/eksport/report/export/stock/export/report'
                                ],
                                [
                                    'title' => 'Build-Up Report',
                                    'route_name' => 'international.eksport.report.export.build.up.report',
                                    'url' => '/international/eksport/report/export/build/up/report'
                                ],
                                [
                                    'title' => 'Manifest Report',
                                    'route_name' => 'international.eksport.report.export.manifest.report',
                                    'url' => '/international/eksport/report/export/manifest/report'
                                ],
                                [
                                    'title' => 'Invoice Export Report',
                                    'route_name' => 'international.eksport.report.export.invoice.export.report',
                                    'url' => '/international/eksport/report/export/invoice/export/report'
                                ],
                                [
                                    'title' => 'Offload Report',
                                    'route_name' => 'international.eksport.report.export.offload.report',
                                    'url' => '/international/eksport/report/export/offload/report'
                                ]
                            ],
                            'route_name' => 'international.eksport.report.export.booking.report',
                            'active_pattern' => 'international.eksport.report.export.booking.*'
                        ]
                    ]
                ]
            ]
        ],
        [
            'menu_label' => 'Domestik',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'Incoming',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'Breakdown',
                            'children' => [
                                [
                                    'title' => 'Input Breakdown Checklist',
                                    'route_name' => 'domestik.incoming.breakdown.input.breakdown.checklist',
                                    'url' => '/domestik/incoming/breakdown/input/breakdown/checklist'
                                ],
                                [
                                    'title' => 'Input Detail SMU Incoming',
                                    'route_name' => 'domestik.incoming.breakdown.input.detail.smu.incoming',
                                    'url' => '/domestik/incoming/breakdown/input/detail/smu/incoming'
                                ],
                                [
                                    'title' => 'Simpan Breakdown',
                                    'route_name' => 'domestik.incoming.breakdown.simpan.breakdown',
                                    'url' => '/domestik/incoming/breakdown/simpan/breakdown'
                                ],
                                [
                                    'title' => 'Multi SMU dalam Satu Breakdown',
                                    'route_name' => 'domestik.incoming.breakdown.multi.smu.dalam.satu.breakdown',
                                    'url' => '/domestik/incoming/breakdown/multi/smu/dalam/satu/breakdown'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.breakdown.input.breakdown.checklist',
                            'active_pattern' => 'domestik.incoming.breakdown.input.breakdown.*'
                        ],
                        [
                            'title' => 'Irregularities & Damage',
                            'children' => [
                                [
                                    'title' => 'Input Irregularities',
                                    'route_name' => 'domestik.incoming.irregularities.and.damage.input.irregularities',
                                    'url' => '/domestik/incoming/irregularities/and/damage/input/irregularities'
                                ],
                                [
                                    'title' => 'Generate Nomor Irregularities',
                                    'route_name' => 'domestik.incoming.irregularities.and.damage.generate.nomor.irregularities',
                                    'url' => '/domestik/incoming/irregularities/and/damage/generate/nomor/irregularities'
                                ],
                                [
                                    'title' => 'Input Cargo Damage',
                                    'route_name' => 'domestik.incoming.irregularities.and.damage.input.cargo.damage',
                                    'url' => '/domestik/incoming/irregularities/and/damage/input/cargo/damage'
                                ],
                                [
                                    'title' => 'Cargo Damage Report',
                                    'route_name' => 'domestik.incoming.irregularities.and.damage.cargo.damage.report',
                                    'url' => '/domestik/incoming/irregularities/and/damage/cargo/damage/report'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.irregularities.and.damage.input.irregularities',
                            'active_pattern' => 'domestik.incoming.irregularities.and.damage.input.*'
                        ],
                        [
                            'title' => 'Storage Incoming',
                            'children' => [
                                [
                                    'title' => 'Input Storage Incoming',
                                    'route_name' => 'domestik.incoming.storage.incoming.input.storage.incoming',
                                    'url' => '/domestik/incoming/storage/incoming/input/storage/incoming'
                                ],
                                [
                                    'title' => 'Stock Report Incoming',
                                    'route_name' => 'domestik.incoming.storage.incoming.stock.report.incoming',
                                    'url' => '/domestik/incoming/storage/incoming/stock/report/incoming'
                                ],
                                [
                                    'title' => 'Find Data Cargo',
                                    'route_name' => 'domestik.incoming.storage.incoming.find.data.cargo',
                                    'url' => '/domestik/incoming/storage/incoming/find/data/cargo'
                                ],
                                [
                                    'title' => 'Monitoring Storage Incoming',
                                    'route_name' => 'domestik.incoming.storage.incoming.monitoring.storage.incoming',
                                    'url' => '/domestik/incoming/storage/incoming/monitoring/storage/incoming'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.storage.incoming.input.storage.incoming',
                            'active_pattern' => 'domestik.incoming.storage.incoming.input.storage.*'
                        ],
                        [
                            'title' => 'Delivery Incoming',
                            'children' => [
                                [
                                    'title' => 'Cargo Weighing Proof Incoming',
                                    'route_name' => 'domestik.incoming.delivery.incoming.cargo.weighing.proof.incoming',
                                    'url' => '/domestik/incoming/delivery/incoming/cargo/weighing/proof/incoming'
                                ],
                                [
                                    'title' => 'Report Incoming CWP',
                                    'route_name' => 'domestik.incoming.delivery.incoming.report.incoming.cwp',
                                    'url' => '/domestik/incoming/delivery/incoming/report/incoming/cwp'
                                ],
                                [
                                    'title' => 'Void Incoming CWP',
                                    'route_name' => 'domestik.incoming.delivery.incoming.void.incoming.cwp',
                                    'url' => '/domestik/incoming/delivery/incoming/void/incoming/cwp'
                                ],
                                [
                                    'title' => 'Delivery Order',
                                    'route_name' => 'domestik.incoming.delivery.incoming.delivery.order',
                                    'url' => '/domestik/incoming/delivery/incoming/delivery/order'
                                ],
                                [
                                    'title' => 'Cargo Out / Release',
                                    'route_name' => 'domestik.incoming.delivery.incoming.cargo.out.release',
                                    'url' => '/domestik/incoming/delivery/incoming/cargo/out/release'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.delivery.incoming.cargo.weighing.proof.incoming',
                            'active_pattern' => 'domestik.incoming.delivery.incoming.cargo.weighing.proof.*'
                        ],
                        [
                            'title' => 'Cashier Incoming',
                            'children' => [
                                [
                                    'title' => 'Official Receipt Incoming',
                                    'route_name' => 'domestik.incoming.cashier.incoming.official.receipt.incoming',
                                    'url' => '/domestik/incoming/cashier/incoming/official/receipt/incoming'
                                ],
                                [
                                    'title' => 'Recapitulation OR / DRSC Incoming',
                                    'route_name' => 'domestik.incoming.cashier.incoming.recapitulation.or.drsc.incoming',
                                    'url' => '/domestik/incoming/cashier/incoming/recapitulation/or/drsc/incoming'
                                ],
                                [
                                    'title' => 'Void OR Incoming',
                                    'route_name' => 'domestik.incoming.cashier.incoming.void.or.incoming',
                                    'url' => '/domestik/incoming/cashier/incoming/void/or/incoming'
                                ],
                                [
                                    'title' => 'Monitoring DO / CWP Belum Bayar',
                                    'route_name' => 'domestik.incoming.cashier.incoming.monitoring.do.cwp.belum.bayar',
                                    'url' => '/domestik/incoming/cashier/incoming/monitoring/do/cwp/belum/bayar'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.cashier.incoming.official.receipt.incoming',
                            'active_pattern' => 'domestik.incoming.cashier.incoming.official.receipt.*'
                        ],
                        [
                            'title' => 'Report Incoming',
                            'children' => [
                                [
                                    'title' => 'Breakdown Report',
                                    'route_name' => 'domestik.incoming.report.incoming.breakdown.report',
                                    'url' => '/domestik/incoming/report/incoming/breakdown/report'
                                ],
                                [
                                    'title' => 'Stock Incoming Report',
                                    'route_name' => 'domestik.incoming.report.incoming.stock.incoming.report',
                                    'url' => '/domestik/incoming/report/incoming/stock/incoming/report'
                                ],
                                [
                                    'title' => 'Cargo Out Report',
                                    'route_name' => 'domestik.incoming.report.incoming.cargo.out.report',
                                    'url' => '/domestik/incoming/report/incoming/cargo/out/report'
                                ],
                                [
                                    'title' => 'Irregularities Report',
                                    'route_name' => 'domestik.incoming.report.incoming.irregularities.report',
                                    'url' => '/domestik/incoming/report/incoming/irregularities/report'
                                ],
                                [
                                    'title' => 'Cargo Damage Report',
                                    'route_name' => 'domestik.incoming.report.incoming.cargo.damage.report',
                                    'url' => '/domestik/incoming/report/incoming/cargo/damage/report'
                                ],
                                [
                                    'title' => 'Cashier Incoming Report',
                                    'route_name' => 'domestik.incoming.report.incoming.cashier.incoming.report',
                                    'url' => '/domestik/incoming/report/incoming/cashier/incoming/report'
                                ]
                            ],
                            'route_name' => 'domestik.incoming.report.incoming.breakdown.report',
                            'active_pattern' => 'domestik.incoming.report.incoming.breakdown.*'
                        ]
                    ]
                ],
                [
                    'title' => 'Outgoing',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'Acceptance',
                            'children' => [
                                [
                                    'title' => 'Cargo Weighing Proof / CWP',
                                    'route_name' => 'domestik.outgoing.acceptance.cargo.weighing.proof.cwp',
                                    'url' => '/domestik/outgoing/acceptance/cargo/weighing/proof/cwp'
                                ],
                                [
                                    'title' => 'Integrasi Timbangan',
                                    'route_name' => 'domestik.outgoing.acceptance.integrasi.timbangan',
                                    'url' => '/domestik/outgoing/acceptance/integrasi/timbangan'
                                ],
                                [
                                    'title' => 'Perhitungan CAW',
                                    'route_name' => 'domestik.outgoing.acceptance.perhitungan.caw',
                                    'url' => '/domestik/outgoing/acceptance/perhitungan/caw'
                                ],
                                [
                                    'title' => 'Cetak CWP / Bukti Timbang',
                                    'route_name' => 'domestik.outgoing.acceptance.cetak.cwp.bukti.timbang',
                                    'url' => '/domestik/outgoing/acceptance/cetak/cwp/bukti/timbang'
                                ],
                                [
                                    'title' => 'Report CWP per Shift',
                                    'route_name' => 'domestik.outgoing.acceptance.report.cwp.per.shift',
                                    'url' => '/domestik/outgoing/acceptance/report/cwp/per/shift'
                                ],
                                [
                                    'title' => 'Void CWP',
                                    'route_name' => 'domestik.outgoing.acceptance.void.cwp',
                                    'url' => '/domestik/outgoing/acceptance/void/cwp'
                                ]
                            ],
                            'route_name' => 'domestik.outgoing.acceptance.cargo.weighing.proof.cwp',
                            'active_pattern' => 'domestik.outgoing.acceptance.cargo.weighing.proof.*'
                        ],
                        [
                            'title' => 'Cashier Outgoing',
                            'children' => [
                                [
                                    'title' => 'Official Receipt / Invoice',
                                    'route_name' => 'domestik.outgoing.cashier.outgoing.official.receipt.invoice',
                                    'url' => '/domestik/outgoing/cashier/outgoing/official/receipt/invoice'
                                ],
                                [
                                    'title' => 'Ubah Customer Penagihan',
                                    'route_name' => 'domestik.outgoing.cashier.outgoing.ubah.customer.penagihan',
                                    'url' => '/domestik/outgoing/cashier/outgoing/ubah/customer/penagihan'
                                ],
                                [
                                    'title' => 'Monitoring CWP Belum Bayar',
                                    'route_name' => 'domestik.outgoing.cashier.outgoing.monitoring.cwp.belum.bayar',
                                    'url' => '/domestik/outgoing/cashier/outgoing/monitoring/cwp/belum/bayar'
                                ],
                                [
                                    'title' => 'Recapitulation OR / DRSC',
                                    'route_name' => 'domestik.outgoing.cashier.outgoing.recapitulation.or.drsc',
                                    'url' => '/domestik/outgoing/cashier/outgoing/recapitulation/or/drsc'
                                ],
                                [
                                    'title' => 'Void OR Outgoing',
                                    'route_name' => 'domestik.outgoing.cashier.outgoing.void.or.outgoing',
                                    'url' => '/domestik/outgoing/cashier/outgoing/void/or/outgoing'
                                ]
                            ],
                            'route_name' => 'domestik.outgoing.cashier.outgoing.official.receipt.invoice',
                            'active_pattern' => 'domestik.outgoing.cashier.outgoing.official.receipt.*'
                        ],
                        [
                            'title' => 'Storage Outgoing',
                            'children' => [
                                [
                                    'title' => 'Stock Cargo Siap Build-Up',
                                    'route_name' => 'domestik.outgoing.storage.outgoing.stock.cargo.siap.build.up',
                                    'url' => '/domestik/outgoing/storage/outgoing/stock/cargo/siap/build/up'
                                ],
                                [
                                    'title' => 'Filter Stock Outgoing',
                                    'route_name' => 'domestik.outgoing.storage.outgoing.filter.stock.outgoing',
                                    'url' => '/domestik/outgoing/storage/outgoing/filter/stock/outgoing'
                                ],
                                [
                                    'title' => 'Monitoring Stock per Tanggal',
                                    'route_name' => 'domestik.outgoing.storage.outgoing.monitoring.stock.per.tanggal',
                                    'url' => '/domestik/outgoing/storage/outgoing/monitoring/stock/per/tanggal'
                                ]
                            ],
                            'route_name' => 'domestik.outgoing.storage.outgoing.stock.cargo.siap.build.up',
                            'active_pattern' => 'domestik.outgoing.storage.outgoing.stock.cargo.siap.build.*'
                        ],
                        [
                            'title' => 'Delivery / Build-Up',
                            'children' => [
                                [
                                    'title' => 'Cargo Build-Up',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.cargo.build.up',
                                    'url' => '/domestik/outgoing/delivery/build/up/cargo/build/up'
                                ],
                                [
                                    'title' => 'Pilih SMU untuk Build-Up',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.pilih.smu.untuk.build.up',
                                    'url' => '/domestik/outgoing/delivery/build/up/pilih/smu/untuk/build/up'
                                ],
                                [
                                    'title' => 'Input Detail Build-Up',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.input.detail.build.up',
                                    'url' => '/domestik/outgoing/delivery/build/up/input/detail/build/up'
                                ],
                                [
                                    'title' => 'Generate Nomor Build-Up',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.generate.nomor.build.up',
                                    'url' => '/domestik/outgoing/delivery/build/up/generate/nomor/build/up'
                                ],
                                [
                                    'title' => 'Cargo Offload',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.cargo.offload',
                                    'url' => '/domestik/outgoing/delivery/build/up/cargo/offload'
                                ],
                                [
                                    'title' => 'Void Document Build-Up',
                                    'route_name' => 'domestik.outgoing.delivery.build.up.void.document.build.up',
                                    'url' => '/domestik/outgoing/delivery/build/up/void/document/build/up'
                                ]
                            ],
                            'route_name' => 'domestik.outgoing.delivery.build.up.cargo.build.up',
                            'active_pattern' => 'domestik.outgoing.delivery.build.up.cargo.build.*'
                        ],
                        [
                            'title' => 'Report Outgoing',
                            'children' => [
                                [
                                    'title' => 'CWP Daily Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.cwp.daily.report',
                                    'url' => '/domestik/outgoing/report/outgoing/cwp/daily/report'
                                ],
                                [
                                    'title' => 'OR / DRSC Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.or.drsc.report',
                                    'url' => '/domestik/outgoing/report/outgoing/or/drsc/report'
                                ],
                                [
                                    'title' => 'Stock Outgoing Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.stock.outgoing.report',
                                    'url' => '/domestik/outgoing/report/outgoing/stock/outgoing/report'
                                ],
                                [
                                    'title' => 'Build-Up Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.build.up.report',
                                    'url' => '/domestik/outgoing/report/outgoing/build/up/report'
                                ],
                                [
                                    'title' => 'Offload Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.offload.report',
                                    'url' => '/domestik/outgoing/report/outgoing/offload/report'
                                ],
                                [
                                    'title' => 'Unpaid CWP Report',
                                    'route_name' => 'domestik.outgoing.report.outgoing.unpaid.cwp.report',
                                    'url' => '/domestik/outgoing/report/outgoing/unpaid/cwp/report'
                                ]
                            ],
                            'route_name' => 'domestik.outgoing.report.outgoing.cwp.daily.report',
                            'active_pattern' => 'domestik.outgoing.report.outgoing.cwp.daily.*'
                        ]
                    ]
                ]
            ]
        ],
        [
            'menu_label' => 'Master Data',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'Customer',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.customer',
                    'url' => '/master/data/customer'
                ],
                [
                    'title' => 'Shipper',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.shipper',
                    'url' => '/master/data/shipper'
                ],
                [
                    'title' => 'Consignee',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.consignee',
                    'url' => '/master/data/consignee'
                ],
                [
                    'title' => 'Agent',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.agent',
                    'url' => '/master/data/agent'
                ],
                [
                    'title' => 'Airline',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.airline',
                    'url' => '/master/data/airline'
                ],
                [
                    'title' => 'Flight',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.flight',
                    'url' => '/master/data/flight'
                ],
                [
                    'title' => 'Route / Origin / Destination',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.route.origin.destination',
                    'url' => '/master/data/route/origin/destination'
                ],
                [
                    'title' => 'Kind of Goods',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.kind.of.goods',
                    'url' => '/master/data/kind/of/goods'
                ],
                [
                    'title' => 'Special Handling Code',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.special.handling.code',
                    'url' => '/master/data/special/handling/code'
                ],
                [
                    'title' => 'Tariff',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.tariff',
                    'url' => '/master/data/tariff'
                ],
                [
                    'title' => 'Shift',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.shift',
                    'url' => '/master/data/shift'
                ],
                [
                    'title' => 'Warehouse Location',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.warehouse.location',
                    'url' => '/master/data/warehouse/location'
                ],
                [
                    'title' => 'ULD / Cart / Pallet',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.uld.cart.pallet',
                    'url' => '/master/data/uld/cart/pallet'
                ],
                [
                    'title' => 'Customs Document Type',
                    'icon' => 'ti-circle',
                    'route_name' => 'master.data.customs.document.type',
                    'url' => '/master/data/customs/document/type'
                ]
            ]
        ],
        [
            'menu_label' => 'Report',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'International Report',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'Import Report',
                            'route_name' => 'report.international.report.import.report',
                            'url' => '/report/international/report/import/report'
                        ],
                        [
                            'title' => 'Export Report',
                            'route_name' => 'report.international.report.export.report',
                            'url' => '/report/international/report/export/report'
                        ]
                    ]
                ],
                [
                    'title' => 'Domestik Report',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'Incoming Report',
                            'route_name' => 'report.domestik.report.incoming.report',
                            'url' => '/report/domestik/report/incoming/report'
                        ],
                        [
                            'title' => 'Outgoing Report',
                            'route_name' => 'report.domestik.report.outgoing.report',
                            'url' => '/report/domestik/report/outgoing/report'
                        ]
                    ]
                ],
                [
                    'title' => 'Finance Report',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'Invoice Report',
                            'route_name' => 'report.finance.report.invoice.report',
                            'url' => '/report/finance/report/invoice/report'
                        ],
                        [
                            'title' => 'OR / DRSC Report',
                            'route_name' => 'report.finance.report.or.drsc.report',
                            'url' => '/report/finance/report/or/drsc/report'
                        ],
                        [
                            'title' => 'Void Report',
                            'route_name' => 'report.finance.report.void.report',
                            'url' => '/report/finance/report/void/report'
                        ],
                        [
                            'title' => 'Payment Report',
                            'route_name' => 'report.finance.report.payment.report',
                            'url' => '/report/finance/report/payment/report'
                        ]
                    ]
                ],
                [
                    'title' => 'Operational Report',
                    'icon' => 'ti-circle',
                    'children' => [
                        [
                            'title' => 'CWP Daily Report',
                            'route_name' => 'report.operational.report.cwp.daily.report',
                            'url' => '/report/operational/report/cwp/daily/report'
                        ],
                        [
                            'title' => 'OR Recapitulation',
                            'route_name' => 'report.operational.report.or.recapitulation',
                            'url' => '/report/operational/report/or/recapitulation'
                        ],
                        [
                            'title' => 'DRSC',
                            'route_name' => 'report.operational.report.drsc',
                            'url' => '/report/operational/report/drsc'
                        ],
                        [
                            'title' => 'Stock Report',
                            'route_name' => 'report.operational.report.stock.report',
                            'url' => '/report/operational/report/stock/report'
                        ],
                        [
                            'title' => 'Build-Up Report',
                            'route_name' => 'report.operational.report.build.up.report',
                            'url' => '/report/operational/report/build/up/report'
                        ],
                        [
                            'title' => 'Breakdown Report',
                            'route_name' => 'report.operational.report.breakdown.report',
                            'url' => '/report/operational/report/breakdown/report'
                        ],
                        [
                            'title' => 'Irregularities Report',
                            'route_name' => 'report.operational.report.irregularities.report',
                            'url' => '/report/operational/report/irregularities/report'
                        ],
                        [
                            'title' => 'Cargo Damage Report',
                            'route_name' => 'report.operational.report.cargo.damage.report',
                            'url' => '/report/operational/report/cargo/damage/report'
                        ],
                        [
                            'title' => 'Unpaid Monitoring Report',
                            'route_name' => 'report.operational.report.unpaid.monitoring.report',
                            'url' => '/report/operational/report/unpaid/monitoring/report'
                        ]
                    ]
                ]
            ]
        ],
        [
            'menu_label' => 'System',
            'icon' => 'ti-dots',
            'children' => [
                [
                    'title' => 'User Management',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.user.management',
                    'url' => '/system/user/management'
                ],
                [
                    'title' => 'Role & Permission',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.role.and.permission',
                    'url' => '/system/role/and/permission'
                ],
                [
                    'title' => 'Menu Authorization',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.menu.authorization',
                    'url' => '/system/menu/authorization'
                ],
                [
                    'title' => 'Audit Trail',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.audit.trail',
                    'url' => '/system/audit/trail'
                ],
                [
                    'title' => 'Numbering Configuration',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.numbering.configuration',
                    'url' => '/system/numbering/configuration'
                ],
                [
                    'title' => 'Warehouse Configuration',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.warehouse.configuration',
                    'url' => '/system/warehouse/configuration'
                ],
                [
                    'title' => 'Printer Configuration',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.printer.configuration',
                    'url' => '/system/printer/configuration'
                ],
                [
                    'title' => 'Timbangan Configuration',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.timbangan.configuration',
                    'url' => '/system/timbangan/configuration'
                ],
                [
                    'title' => 'EDI Configuration',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.edi.configuration',
                    'url' => '/system/edi/configuration'
                ],
                [
                    'title' => 'Application Setting',
                    'icon' => 'ti-circle',
                    'route_name' => 'system.application.setting',
                    'url' => '/system/application/setting'
                ]
            ]
        ]
    ],
];
