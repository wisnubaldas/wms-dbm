-- ============================================================
-- WMS CARGO — DDL MIGRATION SCRIPT
-- Database  : MySQL 8.0+
-- Charset   : utf8mb4
-- Referensi : analisis-gap-flow-bisnis.md, perhitungan-tarif-sewa-gudang.md
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- SECTION 1: MASTER DATA
-- ============================================================

CREATE TABLE business_partners (
    id               BIGINT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    partner_code     VARCHAR(30)      NOT NULL UNIQUE,
    partner_name     VARCHAR(255)     NOT NULL,
    legal_name       VARCHAR(255)     NULL,
    partner_category ENUM('INDIVIDUAL','COMPANY','GOVERNMENT') NOT NULL,
    npwp             VARCHAR(30)      NULL,
    phone            VARCHAR(50)      NULL,
    email            VARCHAR(100)     NULL,
    address          TEXT             NULL,
    payment_type     ENUM('CASH','CREDIT','DEPOSIT') NOT NULL DEFAULT 'CASH',
    credit_limit     DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    status           ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
    created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE partner_roles (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_code  VARCHAR(30)  NOT NULL UNIQUE,
    role_name  VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE partner_role_maps (
    business_partner_id BIGINT UNSIGNED NOT NULL,
    partner_role_id     BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (business_partner_id, partner_role_id),
    FOREIGN KEY (business_partner_id) REFERENCES business_partners(id) ON DELETE CASCADE,
    FOREIGN KEY (partner_role_id)     REFERENCES partner_roles(id)     ON DELETE CASCADE
);

CREATE TABLE airlines (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    airline_code CHAR(2)      NOT NULL UNIQUE,
    airline_name VARCHAR(150) NOT NULL,
    is_active    BOOLEAN      DEFAULT TRUE,
    created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE airports (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    airport_code CHAR(3)      NOT NULL UNIQUE,
    airport_name VARCHAR(150) NOT NULL,
    city_name    VARCHAR(100) NULL,
    country_code CHAR(2)      NULL,
    created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE warehouses (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    warehouse_code VARCHAR(20)  NOT NULL UNIQUE,
    warehouse_name VARCHAR(150) NOT NULL,
    warehouse_type ENUM('DOMESTIC','INTERNATIONAL') NOT NULL,
    address        TEXT         NULL,
    is_active      BOOLEAN      DEFAULT TRUE,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Master Kategori Kargo (SHC IATA)
CREATE TABLE kind_of_goods (
    kode_kategori      VARCHAR(3)   PRIMARY KEY,
    nama_kategori      VARCHAR(100) NOT NULL,
    tipe_kargo         VARCHAR(20)  NOT NULL,
    lokasi_penyimpanan VARCHAR(100) NOT NULL,
    catatan_penanganan TEXT         NULL,
    requires_doc_check BOOLEAN      DEFAULT FALSE,
    is_active          BOOLEAN      DEFAULT TRUE,
    created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO kind_of_goods VALUES
('GEN','General Cargo','General','Rak Standar / Dry Area','Suhu ruangan, penumpukan standar.',FALSE,TRUE,NOW(),NOW()),
('PER','Perishable Cargo','Special','Cold Storage / Chiller','Cek suhu berkala. FIFO. Prioritas cepat.',TRUE,TRUE,NOW(),NOW()),
('DGR','Dangerous Goods','DG','DG Room','Cek MSDS. Pisahkan antar-kelas. Jauhkan dari makanan.',TRUE,TRUE,NOW(),NOW()),
('VAL','Valuable Cargo','Special','Strong Room / Brankas','Dual-key. CCTV 24/7. Pengawalan saat pindah.',TRUE,TRUE,NOW(),NOW()),
('AVI','Live Animal','Special','Live Animal Room','Sirkulasi udara max. Akses Karantina Hewan. Tidak ditumpuk.',TRUE,TRUE,NOW(),NOW()),
('VUN','Vulnerable Cargo','Special','Wire Mesh Cage','Area terkunci dan CCTV. Barang elektronik high-end.',FALSE,TRUE,NOW(),NOW()),
('HEA','Heavy / Outsized Cargo','Oversize','Open Yard / Palet Bawah','Wajib forklift berat/crane. Dilarang rak atas.',FALSE,TRUE,NOW(),NOW()),
('WET','Wet Cargo','Special','Wet Area / Palet Plastik','Gunakan alas penyerap cairan. Awasi kebocoran.',FALSE,TRUE,NOW(),NOW()),
('HUM','Human Remains','Special','Area Transit Khusus','Dokumen Dinkes dan Kedutaan wajib lengkap.',TRUE,TRUE,NOW(),NOW()),
('MAG','Magnetized Cargo','DG','Area Khusus Magnetik','Jauhkan dari pesawat dan elektronik.',TRUE,TRUE,NOW(),NOW()),
('RRW','Radioactive','DG','Area Khusus Radiasi','IATA DGR Class 7. APD wajib. Koordinasi BAPETEN.',TRUE,TRUE,NOW(),NOW()),
('DIP','Diplomatic Cargo','Special','Area Prioritas','Tidak boleh dibuka tanpa otorisasi Kemlu.',TRUE,TRUE,NOW(),NOW());

-- Lokasi rak gudang: format [ZONE]-[ROW]-[SLOT] contoh A-01-01
CREATE TABLE storage_locations (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    warehouse_id   BIGINT UNSIGNED NOT NULL,
    location_code  VARCHAR(20)  NOT NULL,
    zone           VARCHAR(5)   NOT NULL,
    row_no         TINYINT UNSIGNED NOT NULL,
    slot_no        TINYINT UNSIGNED NOT NULL,
    max_weight     DECIMAL(10,2) NULL,
    kind_of_goods  VARCHAR(3)   NULL,
    is_active      BOOLEAN      DEFAULT TRUE,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_location (warehouse_id, location_code),
    FOREIGN KEY (warehouse_id)  REFERENCES warehouses(id),
    FOREIGN KEY (kind_of_goods) REFERENCES kind_of_goods(kode_kategori)
);

CREATE TABLE master_instansi (
    kode_instansi      VARCHAR(10)  PRIMARY KEY,
    nama_instansi      VARCHAR(100) NOT NULL,
    deskripsi_wewenang TEXT         NULL,
    is_active          BOOLEAN      DEFAULT TRUE,
    created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE master_lartas_rule (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_instansi     VARCHAR(10)  NOT NULL,
    target_kategori   VARCHAR(3)   NULL,
    target_hs_prefix  VARCHAR(10)  NULL,
    nama_dokumen_izin VARCHAR(150) NOT NULL,
    instruksi_gudang  TEXT         NOT NULL,
    is_active         BOOLEAN      DEFAULT TRUE,
    FOREIGN KEY (kode_instansi)  REFERENCES master_instansi(kode_instansi),
    FOREIGN KEY (target_kategori) REFERENCES kind_of_goods(kode_kategori)
);

-- ============================================================
-- SECTION 2: DOMESTIC OUTGOING (CWP / BTB)
-- Referensi: user-story-gudang-domestik-incoming-outgoing.md (OUT-001-006)
-- ============================================================

-- Header CWP/BTB — format nomor: CWP[DDMMYYYY][NNNNNN]
CREATE TABLE cwp_headers (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cwp_no                 VARCHAR(30)     NOT NULL UNIQUE,
    warehouse_id           BIGINT UNSIGNED NOT NULL,
    shipper_id             BIGINT UNSIGNED NOT NULL,
    destination_airport_id BIGINT UNSIGNED NOT NULL,
    airline_id             BIGINT UNSIGNED NOT NULL,
    flight_no              VARCHAR(20)     NULL,
    flight_date            DATE            NULL,
    kind_of_goods_id       VARCHAR(3)      NOT NULL DEFAULT 'GEN',
    total_pieces           INT UNSIGNED    NOT NULL,
    gross_weight           DECIMAL(12,2)   NOT NULL,
    pallet_weight          DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    actual_weight          DECIMAL(12,2)   NOT NULL,
    volume_weight          DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    chargeable_weight      DECIMAL(12,2)   NOT NULL,
    status                 ENUM('DRAFT','POSTED','PAID','STORED','DISPATCHED','VOID') DEFAULT 'DRAFT',
    notes                  TEXT            NULL,
    created_by             BIGINT UNSIGNED NULL,
    created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id)           REFERENCES warehouses(id),
    FOREIGN KEY (shipper_id)             REFERENCES business_partners(id),
    FOREIGN KEY (destination_airport_id) REFERENCES airports(id),
    FOREIGN KEY (airline_id)             REFERENCES airlines(id),
    FOREIGN KEY (kind_of_goods_id)       REFERENCES kind_of_goods(kode_kategori),
    INDEX idx_cwp_status  (status),
    INDEX idx_cwp_shipper (shipper_id),
    INDEX idx_cwp_flight  (airline_id, flight_date)
);

-- Detail dimensi koli per CWP (multi-volume)
CREATE TABLE cwp_details (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cwp_header_id  BIGINT UNSIGNED NOT NULL,
    hawb_no        VARCHAR(50)     NULL,
    smu_no         VARCHAR(50)     NULL,
    pieces         INT UNSIGNED    NOT NULL,
    length_cm      DECIMAL(8,2)    NULL,
    width_cm       DECIMAL(8,2)    NULL,
    height_cm      DECIMAL(8,2)    NULL,
    gross_weight   DECIMAL(12,2)   NOT NULL,
    vol_weight     DECIMAL(12,2)   NULL,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cwp_header_id) REFERENCES cwp_headers(id) ON DELETE CASCADE
);

-- Riwayat void CWP
CREATE TABLE cwp_voids (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cwp_header_id  BIGINT UNSIGNED NOT NULL,
    void_reason    TEXT            NOT NULL,
    voided_by      BIGINT UNSIGNED NOT NULL,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cwp_header_id) REFERENCES cwp_headers(id) ON DELETE CASCADE
);

-- ============================================================
-- SECTION 3: BILLING & PAYMENTS
-- Referensi: perhitungan-tarif-sewa-gudang.md
-- ============================================================

-- Invoice polymorphic — billable_type: cwp_headers|incoming_breakdowns|export_acceptance_headers
CREATE TABLE invoices (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_no           VARCHAR(30)     NOT NULL UNIQUE,
    billable_type        VARCHAR(50)     NOT NULL,
    billable_id          BIGINT UNSIGNED NOT NULL,
    billed_to_partner_id BIGINT UNSIGNED NOT NULL,
    shift_id             BIGINT UNSIGNED NULL,
    cashier_id           BIGINT UNSIGNED NULL,
    payment_type         ENUM('CASH','CREDIT','DEPOSIT','TRANSFER') NOT NULL DEFAULT 'CASH',
    status               ENUM('UNPAID','PAID','VOID') DEFAULT 'UNPAID',
    subtotal_amount      DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    discount_amount      DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    total_amount         DECIMAL(15,2)   NOT NULL,
    notes                TEXT            NULL,
    voided_by            BIGINT UNSIGNED NULL,
    voided_at            TIMESTAMP       NULL,
    void_reason          TEXT            NULL,
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (billed_to_partner_id) REFERENCES business_partners(id),
    FOREIGN KEY (shift_id)             REFERENCES shifts(id),
    INDEX idx_invoice_billable (billable_type, billable_id),
    INDEX idx_invoice_status   (status),
    INDEX idx_invoice_partner  (billed_to_partner_id)
);

-- Rincian komponen biaya — snapshot rate saat invoice dibuat
CREATE TABLE invoice_details (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id           BIGINT UNSIGNED NOT NULL,
    tariff_component_id  BIGINT UNSIGNED NULL,
    charge_code          VARCHAR(30)     NOT NULL,
    charge_name          VARCHAR(100)    NOT NULL,
    quantity             DECIMAL(12,4)   NOT NULL DEFAULT 0,
    unit                 VARCHAR(20)     NULL,
    rate                 DECIMAL(15,4)   NOT NULL DEFAULT 0,
    amount               DECIMAL(15,2)   NOT NULL,
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id)          REFERENCES invoices(id)          ON DELETE CASCADE,
    FOREIGN KEY (tariff_component_id) REFERENCES tariff_components(id)
);

-- Pembayaran invoice
CREATE TABLE payments (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id     BIGINT UNSIGNED NOT NULL,
    payment_method ENUM('CASH','TRANSFER','DEPOSIT','CREDIT','VOUCHER') NOT NULL,
    amount         DECIMAL(15,2)   NOT NULL,
    change_amount  DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    payment_date   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reference_no   VARCHAR(100)    NULL,
    received_by    BIGINT UNSIGNED NULL,
    notes          TEXT            NULL,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

-- ============================================================
-- SECTION 4: DOMESTIC INCOMING
-- Referensi: user-story-gudang-domestik-incoming-outgoing.md (INC-001-019)
-- ============================================================

CREATE TABLE incoming_flights (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    flight_no         VARCHAR(20)  NOT NULL,
    airline_id        BIGINT UNSIGNED NOT NULL,
    origin_airport_id BIGINT UNSIGNED NULL,
    arrival_date      DATE         NOT NULL,
    arrival_time      TIME         NULL,
    status            ENUM('SCHEDULED','ARRIVED','BREAKDOWN','COMPLETED') DEFAULT 'SCHEDULED',
    created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (airline_id)        REFERENCES airlines(id),
    FOREIGN KEY (origin_airport_id) REFERENCES airports(id)
);

CREATE TABLE incoming_manifests (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incoming_flight_id BIGINT UNSIGNED NOT NULL,
    manifest_no        VARCHAR(50)     NOT NULL UNIQUE,
    total_pieces       INT UNSIGNED    NULL,
    total_weight       DECIMAL(12,2)   NULL,
    source             ENUM('MANUAL','EXCEL','EDI') DEFAULT 'MANUAL',
    created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_flight_id) REFERENCES incoming_flights(id) ON DELETE CASCADE
);

CREATE TABLE incoming_breakdowns (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incoming_manifest_id BIGINT UNSIGNED NOT NULL,
    brk_no               VARCHAR(30)     NULL UNIQUE,
    smu_no               VARCHAR(50)     NOT NULL,
    consignee_id         BIGINT UNSIGNED NULL,
    kind_of_goods_id     VARCHAR(3)      NOT NULL DEFAULT 'GEN',
    manifest_pieces      INT UNSIGNED    NOT NULL,
    manifest_weight      DECIMAL(12,2)   NOT NULL,
    actual_pieces        INT UNSIGNED    NULL,
    actual_weight        DECIMAL(12,2)   NULL,
    breakdown_date       DATE            NOT NULL,
    storage_in_date      DATE            NOT NULL,
    status               ENUM('STORAGE','INVOICED','PAID','DO_ISSUED','DELIVERED','SHORTLANDED','ON_HOLD','BAHANDEL','VOID') DEFAULT 'STORAGE',
    previous_status      VARCHAR(30)      NULL COMMENT 'Status sebelum ON_HOLD/BAHANDEL; dipulihkan saat release',
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_manifest_id) REFERENCES incoming_manifests(id) ON DELETE CASCADE,
    FOREIGN KEY (consignee_id)         REFERENCES business_partners(id),
    FOREIGN KEY (kind_of_goods_id)     REFERENCES kind_of_goods(kode_kategori),
    INDEX idx_brk_status (status),
    INDEX idx_brk_smu    (smu_no)
);

CREATE TABLE incoming_locations (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incoming_breakdown_id BIGINT UNSIGNED NOT NULL,
    storage_location_id   BIGINT UNSIGNED NULL,
    location_code         VARCHAR(20)     NOT NULL,
    pieces                INT UNSIGNED    NOT NULL,
    stored_at             TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    moved_at              TIMESTAMP       NULL,
    created_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_breakdown_id) REFERENCES incoming_breakdowns(id) ON DELETE CASCADE,
    FOREIGN KEY (storage_location_id)   REFERENCES storage_locations(id)
);

CREATE TABLE delivery_orders (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    do_no                 VARCHAR(30)     NOT NULL UNIQUE,
    incoming_breakdown_id BIGINT UNSIGNED NOT NULL,
    consignee_id          BIGINT UNSIGNED NULL,
    invoice_id            BIGINT UNSIGNED NULL,
    issued_by             BIGINT UNSIGNED NULL,
    issued_at             TIMESTAMP       NULL,
    expired_at            DATE            NULL,
    status                ENUM('DRAFT','ISSUED','RELEASED','EXPIRED','VOID') DEFAULT 'DRAFT',
    created_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_breakdown_id) REFERENCES incoming_breakdowns(id),
    FOREIGN KEY (consignee_id)          REFERENCES business_partners(id),
    FOREIGN KEY (invoice_id)            REFERENCES invoices(id)
);

CREATE TABLE proof_of_delivery (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    delivery_order_id BIGINT UNSIGNED NOT NULL,
    receiver_name     VARCHAR(150)    NOT NULL,
    identity_no       VARCHAR(50)     NOT NULL,
    identity_type     VARCHAR(20)     NULL,
    received_at       TIMESTAMP       NOT NULL,
    notes             TEXT            NULL,
    created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_order_id) REFERENCES delivery_orders(id) ON DELETE CASCADE
);

-- ============================================================
-- SECTION 5: SYSTEM & AUDIT
-- ============================================================

-- Format nomor: [PREFIX][DDMMYYYY][NNNNNN], reset harian
CREATE TABLE document_sequences (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_type   VARCHAR(50)     NOT NULL,
    prefix          VARCHAR(10)     NOT NULL,
    warehouse_id    BIGINT UNSIGNED NULL,
    reset_period    ENUM('DAILY','MONTHLY','YEARLY') NOT NULL DEFAULT 'DAILY',
    last_sequence   BIGINT UNSIGNED NOT NULL DEFAULT 0,
    last_reset_date DATE            NULL,
    created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_doc_seq (document_type, warehouse_id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
);

INSERT INTO document_sequences (document_type, prefix, reset_period, last_sequence, last_reset_date) VALUES
('CWP','CWP','DAILY',0,CURDATE()),
('BTB','BTB','DAILY',0,CURDATE()),
('INV','INV','DAILY',0,CURDATE()),
('DO', 'DO', 'DAILY',0,CURDATE()),
('BRK','BRK','DAILY',0,CURDATE()),
('BUP','BUP','DAILY',0,CURDATE()),
('IRR','IRR','DAILY',0,CURDATE()),
('NOA','NOA','DAILY',0,CURDATE()),
('CDR','CDR','DAILY',0,CURDATE()),
('EXP','EXP','DAILY',0,CURDATE());

CREATE TABLE audit_logs (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    table_name  VARCHAR(100)    NOT NULL,
    record_id   BIGINT UNSIGNED NOT NULL,
    action      ENUM('INSERT','UPDATE','DELETE','VOID') NOT NULL,
    old_values  JSON            NULL,
    new_values  JSON            NULL,
    user_id     BIGINT UNSIGNED NULL,
    ip_address  VARCHAR(45)     NULL,
    user_agent  VARCHAR(255)    NULL,
    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_table  (table_name, record_id),
    INDEX idx_audit_user   (user_id),
    INDEX idx_audit_action (action, created_at)
);

-- ============================================================
-- SECTION 6: TARIFF MASTER
-- Referensi: perhitungan-tarif-sewa-gudang.md
-- ============================================================

CREATE TABLE tariff_groups (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_code     VARCHAR(30)  NOT NULL UNIQUE,
    group_name     VARCHAR(100) NOT NULL,
    warehouse_type ENUM('DOMESTIC','INTERNATIONAL') NOT NULL,
    direction      ENUM('OUTGOING','INCOMING','EXPORT','IMPORT') NOT NULL,
    is_active      BOOLEAN      DEFAULT TRUE,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tariff_groups_type_dir (warehouse_type, direction)
);

CREATE TABLE tariff_components (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    component_code VARCHAR(30)  NOT NULL UNIQUE,
    component_name VARCHAR(100) NOT NULL,
    basis          ENUM('PER_KG','PER_KG_PER_DAY','FLAT','PERCENTAGE') NOT NULL,
    sort_order     TINYINT UNSIGNED DEFAULT 0,
    is_active      BOOLEAN      DEFAULT TRUE,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE tariff_rates (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tariff_group_id     BIGINT UNSIGNED NOT NULL,
    tariff_component_id BIGINT UNSIGNED NOT NULL,
    rate                DECIMAL(15,4)   NOT NULL,
    minimum_charge      DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    free_days           TINYINT UNSIGNED NOT NULL DEFAULT 0,
    effective_from      DATE            NOT NULL,
    effective_to        DATE            NULL,
    created_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tariff_group_id)     REFERENCES tariff_groups(id),
    FOREIGN KEY (tariff_component_id) REFERENCES tariff_components(id),
    UNIQUE KEY uq_tariff_rate (tariff_group_id, tariff_component_id, effective_from)
);

CREATE TABLE tariff_agreements (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    agreement_no       VARCHAR(50)      NOT NULL UNIQUE,
    partner_id         BIGINT UNSIGNED  NULL,
    airline_id         BIGINT UNSIGNED  NULL,
    tariff_rate_id     BIGINT UNSIGNED  NOT NULL,
    override_rate      DECIMAL(15,4)    NOT NULL,
    override_minimum   DECIMAL(15,2)    NULL,
    override_free_days TINYINT UNSIGNED NULL,
    payment_type       ENUM('CASH','CREDIT','DEPOSIT') NOT NULL DEFAULT 'CASH',
    valid_from         DATE             NOT NULL,
    valid_to           DATE             NULL,
    notes              TEXT             NULL,
    created_by         BIGINT UNSIGNED  NULL,
    created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (partner_id)     REFERENCES business_partners(id),
    FOREIGN KEY (airline_id)     REFERENCES airlines(id),
    FOREIGN KEY (tariff_rate_id) REFERENCES tariff_rates(id),
    INDEX idx_agr_partner (partner_id, valid_from, valid_to),
    INDEX idx_agr_airline (airline_id, valid_from, valid_to),
    CONSTRAINT chk_agr_target CHECK (
        (partner_id IS NOT NULL AND airline_id IS NULL) OR
        (partner_id IS NULL AND airline_id IS NOT NULL)
    )
);

CREATE TABLE shifts (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shift_name   VARCHAR(50)  NOT NULL,
    start_time   TIME         NOT NULL,
    end_time     TIME         NOT NULL,
    is_overnight BOOLEAN      DEFAULT FALSE,
    is_active    BOOLEAN      DEFAULT TRUE,
    created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO tariff_groups (group_code, group_name, warehouse_type, direction) VALUES
('DOM-OUT','Tarif Domestik Outgoing','DOMESTIC','OUTGOING'),
('DOM-IN','Tarif Domestik Incoming','DOMESTIC','INCOMING'),
('INTL-EXP','Tarif Internasional Export (MAU)','INTERNATIONAL','EXPORT'),
('INTL-IMP','Tarif Internasional Import (MAU)','INTERNATIONAL','IMPORT');

INSERT INTO tariff_components (component_code, component_name, basis, sort_order) VALUES
('CARGO_CHARGE','Biaya Cargo / Sewa Gudang','PER_KG',1),
('HANDLING','Biaya Handling','PER_KG',2),
('ADMIN','Biaya Administrasi','FLAT',3),
('STORAGE','Biaya Sewa Gudang Harian','PER_KG_PER_DAY',4);

-- Nilai contoh - sesuaikan dengan tarif aktual (ref: perhitungan-tarif-sewa-gudang.md)
INSERT INTO tariff_rates (tariff_group_id, tariff_component_id, rate, minimum_charge, free_days, effective_from) VALUES
(1,1,350.0000,10000.00,0,'2025-01-01'),(1,2,150.0000,5000.00,0,'2025-01-01'),
(1,3,15000.0000,0.00,0,'2025-01-01'),(1,4,250.0000,5000.00,1,'2025-01-01'),
(2,2,150.0000,5000.00,0,'2025-01-01'),(2,3,15000.0000,0.00,0,'2025-01-01'),
(2,4,200.0000,5000.00,2,'2025-01-01'),
(3,1,500.0000,15000.00,0,'2025-01-01'),(3,2,200.0000,10000.00,0,'2025-01-01'),
(3,3,25000.0000,0.00,0,'2025-01-01'),(3,4,300.0000,10000.00,1,'2025-01-01'),
(4,2,200.0000,10000.00,0,'2025-01-01'),(4,3,25000.0000,0.00,0,'2025-01-01'),
(4,4,300.0000,10000.00,3,'2025-01-01');

INSERT INTO shifts (shift_name, start_time, end_time, is_overnight) VALUES
('Shift 1 - Pagi','07:00:00','15:00:00',FALSE),
('Shift 2 - Sore','15:00:00','23:00:00',FALSE),
('Shift 3 - Malam','23:00:00','07:00:00',TRUE);

-- ============================================================
-- SECTION 7: OPERASIONAL LANJUTAN
-- ============================================================

CREATE TABLE cargo_storage_logs (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_type VARCHAR(50)     NOT NULL,
    reference_id   BIGINT UNSIGNED NOT NULL,
    from_location  VARCHAR(20)     NULL,
    to_location    VARCHAR(20)     NOT NULL,
    pieces         INT UNSIGNED    NOT NULL,
    moved_by       BIGINT UNSIGNED NULL,
    moved_at       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes          TEXT            NULL,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
);

-- Laporan irregularitas: shortlanded, over, missing, mislabeled, damaged
CREATE TABLE irregularities (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    irr_no           VARCHAR(30)     NOT NULL UNIQUE,
    reference_type   VARCHAR(50)     NOT NULL,
    reference_id     BIGINT UNSIGNED NOT NULL,
    smu_no           VARCHAR(50)     NULL,
    irr_type         ENUM('SHORTLANDED','OVER_CARRIED','MISSING','MISLABELED','FOUND','DAMAGED') NOT NULL,
    manifest_pieces  INT UNSIGNED    NULL,
    actual_pieces    INT UNSIGNED    NULL,
    difference_pieces INT            NULL,
    description      TEXT            NOT NULL,
    action_taken     TEXT            NULL,
    status           ENUM('OPEN','IN_PROGRESS','RESOLVED','CLOSED') DEFAULT 'OPEN',
    reported_by      BIGINT UNSIGNED NULL,
    resolved_by      BIGINT UNSIGNED NULL,
    resolved_at      TIMESTAMP       NULL,
    created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_irr_ref    (reference_type, reference_id),
    INDEX idx_irr_status (status)
);

-- Cargo hold / bahandel
CREATE TABLE cargo_holds (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_type   VARCHAR(50)     NOT NULL,
    reference_id     BIGINT UNSIGNED NOT NULL,
    hold_reason      TEXT            NOT NULL,
    hold_type        ENUM('ON_HOLD','BAHANDEL') NOT NULL DEFAULT 'ON_HOLD',
    previous_status  VARCHAR(30)     NOT NULL,
    hold_by_instansi VARCHAR(10)     NULL,
    held_by          BIGINT UNSIGNED NULL,
    held_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    release_reason   TEXT            NULL,
    released_by      BIGINT UNSIGNED NULL,
    released_at      TIMESTAMP       NULL,
    status           ENUM('ON_HOLD','RELEASED') DEFAULT 'ON_HOLD',
    created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_hold_ref    (reference_type, reference_id),
    INDEX idx_hold_status (status)
);

-- Notice of Arrival (NOA)
CREATE TABLE noa_headers (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    noa_no                VARCHAR(30)     NOT NULL UNIQUE,
    incoming_breakdown_id BIGINT UNSIGNED NOT NULL,
    consignee_id          BIGINT UNSIGNED NULL,
    storage_days          INT UNSIGNED    NOT NULL DEFAULT 0,
    estimated_charge      DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    status                ENUM('DRAFT','SENT','ACKNOWLEDGED','EXPIRED') DEFAULT 'DRAFT',
    created_by            BIGINT UNSIGNED NULL,
    created_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_breakdown_id) REFERENCES incoming_breakdowns(id),
    FOREIGN KEY (consignee_id)          REFERENCES business_partners(id)
);

CREATE TABLE noa_send_logs (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    noa_id     BIGINT UNSIGNED NOT NULL,
    channel    ENUM('WHATSAPP','EMAIL','PRINT') NOT NULL,
    recipient  VARCHAR(255)    NOT NULL,
    status     ENUM('SENT','FAILED','DELIVERED') DEFAULT 'SENT',
    sent_by    BIGINT UNSIGNED NULL,
    sent_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    response   TEXT            NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (noa_id) REFERENCES noa_headers(id) ON DELETE CASCADE
);

-- Attachment dokumen (MAWB, SPPB, PEB, foto, dll)
CREATE TABLE document_attachments (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_type VARCHAR(50)     NOT NULL,
    reference_id   BIGINT UNSIGNED NOT NULL,
    document_type  VARCHAR(50)     NOT NULL,
    file_name      VARCHAR(255)    NOT NULL,
    file_path      VARCHAR(500)    NOT NULL,
    file_size      INT UNSIGNED    NULL,
    mime_type      VARCHAR(100)    NULL,
    uploaded_by    BIGINT UNSIGNED NULL,
    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_attach_ref (reference_type, reference_id)
);

-- ============================================================
-- SECTION 8: EXPORT INTERNASIONAL (MAU)
-- Referensi: user-story-backlog-import-export-mau.md (EXP-001-015)
-- ============================================================

CREATE TABLE export_bookings (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mawb_no                VARCHAR(20)     NOT NULL UNIQUE,
    airline_id             BIGINT UNSIGNED NOT NULL,
    shipper_id             BIGINT UNSIGNED NULL,
    destination_airport_id BIGINT UNSIGNED NOT NULL,
    flight_no              VARCHAR(20)     NULL,
    flight_date            DATE            NULL,
    booked_pieces          INT UNSIGNED    NULL,
    booked_weight          DECIMAL(12,2)   NULL,
    status                 ENUM('BOOKED','CONFIRMED','CANCELLED','DEPARTED') DEFAULT 'BOOKED',
    created_by             BIGINT UNSIGNED NULL,
    created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (airline_id)             REFERENCES airlines(id),
    FOREIGN KEY (shipper_id)             REFERENCES business_partners(id),
    FOREIGN KEY (destination_airport_id) REFERENCES airports(id)
);

CREATE TABLE export_acceptance_headers (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exp_no                 VARCHAR(30)     NOT NULL UNIQUE,
    export_booking_id      BIGINT UNSIGNED NULL,
    warehouse_id           BIGINT UNSIGNED NOT NULL,
    mawb_no                VARCHAR(20)     NOT NULL,
    shipper_id             BIGINT UNSIGNED NOT NULL,
    destination_airport_id BIGINT UNSIGNED NOT NULL,
    airline_id             BIGINT UNSIGNED NOT NULL,
    flight_no              VARCHAR(20)     NULL,
    flight_date            DATE            NULL,
    kind_of_goods_id       VARCHAR(3)      NOT NULL DEFAULT 'GEN',
    total_pieces           INT UNSIGNED    NOT NULL,
    gross_weight           DECIMAL(12,2)   NOT NULL,
    pallet_weight          DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    actual_weight          DECIMAL(12,2)   NOT NULL,
    volume_weight          DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    chargeable_weight      DECIMAL(12,2)   NOT NULL,
    storage_in_date        DATE            NULL,
    status                 ENUM('DRAFT','WEIGHED','CWP_CREATED','CUSTOMS_WAITING','CUSTOMS_CLEARED','PAID','STORED','BUILD_UP','MANIFEST_FINAL','HANDED_OVER','VOID') DEFAULT 'DRAFT',
    created_by             BIGINT UNSIGNED NULL,
    created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (export_booking_id)        REFERENCES export_bookings(id),
    FOREIGN KEY (warehouse_id)             REFERENCES warehouses(id),
    FOREIGN KEY (shipper_id)               REFERENCES business_partners(id),
    FOREIGN KEY (destination_airport_id)   REFERENCES airports(id),
    FOREIGN KEY (airline_id)               REFERENCES airlines(id),
    FOREIGN KEY (kind_of_goods_id)         REFERENCES kind_of_goods(kode_kategori)
);

CREATE TABLE export_acceptance_details (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    export_acceptance_id   BIGINT UNSIGNED NOT NULL,
    hawb_no                VARCHAR(50)     NOT NULL,
    consignee_name         VARCHAR(255)    NULL,
    destination_airport_id BIGINT UNSIGNED NULL,
    pieces                 INT UNSIGNED    NOT NULL,
    gross_weight           DECIMAL(12,2)   NOT NULL,
    nature_of_goods        TEXT            NULL,
    created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (export_acceptance_id)   REFERENCES export_acceptance_headers(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_airport_id) REFERENCES airports(id)
);

CREATE TABLE export_cwp_dimensions (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    export_acceptance_id BIGINT UNSIGNED NOT NULL,
    hawb_no              VARCHAR(50)     NULL,
    pieces               INT UNSIGNED    NOT NULL,
    length_cm            DECIMAL(8,2)    NOT NULL,
    width_cm             DECIMAL(8,2)    NOT NULL,
    height_cm            DECIMAL(8,2)    NOT NULL,
    vol_weight           DECIMAL(12,2)   NULL,
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (export_acceptance_id) REFERENCES export_acceptance_headers(id) ON DELETE CASCADE
);

-- ============================================================
-- SECTION 9: CUSTOMS / KEPABEANAN
-- Referensi: CEISA 4.0 - https://usermanualceisa40.gitbook.io/portal-ceisa40
-- MCP: https://usermanualceisa40.gitbook.io/portal-ceisa40/~gitbook/mcp
-- ============================================================

-- SPPB / SPBM: Surat Persetujuan Pengeluaran Barang (Import)
CREATE TABLE sppb_records (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incoming_breakdown_id BIGINT UNSIGNED NOT NULL,
    sppb_no               VARCHAR(50)     NOT NULL UNIQUE,
    sppb_date             DATE            NOT NULL,
    customs_office        VARCHAR(100)    NULL,
    consignee_id          BIGINT UNSIGNED NULL,
    importer_npwp         VARCHAR(30)     NULL,
    bc_no                 VARCHAR(50)     NULL,
    hs_code               VARCHAR(20)     NULL,
    status                ENUM('PENDING','APPROVED','REJECTED','EXPIRED') DEFAULT 'PENDING',
    notes                 TEXT            NULL,
    created_by            BIGINT UNSIGNED NULL,
    created_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_breakdown_id) REFERENCES incoming_breakdowns(id),
    FOREIGN KEY (consignee_id)          REFERENCES business_partners(id)
);

-- PEB: Pemberitahuan Ekspor Barang (Export)
CREATE TABLE peb_records (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    export_acceptance_id BIGINT UNSIGNED NOT NULL,
    peb_no               VARCHAR(50)     NOT NULL UNIQUE,
    peb_date             DATE            NOT NULL,
    customs_office       VARCHAR(100)    NULL,
    exporter_npwp        VARCHAR(30)     NULL,
    shipper_id           BIGINT UNSIGNED NULL,
    hs_code              VARCHAR(20)     NULL,
    fob_value            DECIMAL(15,2)   NULL,
    fob_currency         CHAR(3)         NULL DEFAULT 'USD',
    status               ENUM('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
    notes                TEXT            NULL,
    created_by           BIGINT UNSIGNED NULL,
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (export_acceptance_id) REFERENCES export_acceptance_headers(id),
    FOREIGN KEY (shipper_id)           REFERENCES business_partners(id)
);

-- Pecah PU: pemecahan Pemberitahuan Umum
CREATE TABLE pecah_pu_records (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incoming_breakdown_id BIGINT UNSIGNED NOT NULL,
    pu_no                 VARCHAR(50)     NOT NULL,
    bc_no                 VARCHAR(50)     NULL,
    mawb_no               VARCHAR(20)     NULL,
    hawb_no               VARCHAR(50)     NULL,
    pieces                INT UNSIGNED    NULL,
    weight                DECIMAL(12,2)   NULL,
    status                ENUM('PENDING','PROCESSED','REJECTED') DEFAULT 'PENDING',
    processed_by          BIGINT UNSIGNED NULL,
    processed_at          TIMESTAMP       NULL,
    notes                 TEXT            NULL,
    created_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incoming_breakdown_id) REFERENCES incoming_breakdowns(id)
);

-- ============================================================
-- SECTION 10: BUILD-UP (Export)
-- Referensi: user-story-backlog-import-export-mau.md (EXP-019-022)
-- ============================================================

CREATE TABLE uld_masters (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uld_no     VARCHAR(20)  NOT NULL UNIQUE,
    uld_type   VARCHAR(10)  NOT NULL,
    airline_id BIGINT UNSIGNED NULL,
    max_weight DECIMAL(10,2) NULL,
    status     ENUM('AVAILABLE','IN_USE','DAMAGED','RETURNED') DEFAULT 'AVAILABLE',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (airline_id) REFERENCES airlines(id)
);

CREATE TABLE build_up_headers (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bup_no                 VARCHAR(30)     NOT NULL UNIQUE,
    uld_id                 BIGINT UNSIGNED NULL,
    flight_no              VARCHAR(20)     NOT NULL,
    flight_date            DATE            NOT NULL,
    airline_id             BIGINT UNSIGNED NOT NULL,
    destination_airport_id BIGINT UNSIGNED NOT NULL,
    total_pieces           INT UNSIGNED    NULL,
    total_weight           DECIMAL(12,2)   NULL,
    status                 ENUM('OPEN','CLOSED','LOADED','VOID') DEFAULT 'OPEN',
    built_by               BIGINT UNSIGNED NULL,
    closed_at              TIMESTAMP       NULL,
    created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (uld_id)                 REFERENCES uld_masters(id),
    FOREIGN KEY (airline_id)             REFERENCES airlines(id),
    FOREIGN KEY (destination_airport_id) REFERENCES airports(id)
);

CREATE TABLE build_up_details (
    id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    build_up_header_id   BIGINT UNSIGNED NOT NULL,
    export_acceptance_id BIGINT UNSIGNED NOT NULL,
    mawb_no              VARCHAR(20)     NOT NULL,
    pieces               INT UNSIGNED    NOT NULL,
    weight               DECIMAL(12,2)   NOT NULL,
    added_by             BIGINT UNSIGNED NULL,
    added_at             TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (build_up_header_id)   REFERENCES build_up_headers(id) ON DELETE CASCADE,
    FOREIGN KEY (export_acceptance_id) REFERENCES export_acceptance_headers(id)
);

-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;
