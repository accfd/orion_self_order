-- ============================================================
-- DATABASE: Orion Self Order - Mie Gacoan
-- Dibuat berdasarkan analisis ERD
-- ============================================================

CREATE DATABASE IF NOT EXISTS orion_self_order
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE orion_self_order;

-- ============================================================
-- TABEL: PENGATURAN_BAHASA
-- ============================================================
CREATE TABLE PENGATURAN_BAHASA (
    id_bahasa   INT          NOT NULL AUTO_INCREMENT,
    nama_bahasa VARCHAR(100) NOT NULL,
    kode_iso    VARCHAR(10)  NOT NULL,
    PRIMARY KEY (id_bahasa)
);

-- ============================================================
-- TABEL: PENGGUNA
-- ============================================================
CREATE TABLE PENGGUNA (
    id_pengguna  INT          NOT NULL AUTO_INCREMENT,
    id_bahasa    INT          NULL,
    nama_lengkap VARCHAR(150) NOT NULL,
    no_telepon   VARCHAR(20)  NOT NULL,
    email        VARCHAR(150) NOT NULL,
    PRIMARY KEY (id_pengguna),
    CONSTRAINT fk_pengguna_bahasa
        FOREIGN KEY (id_bahasa) REFERENCES PENGATURAN_BAHASA (id_bahasa)
);

-- ============================================================
-- TABEL: OUTLET
-- ============================================================
CREATE TABLE OUTLET (
    id_outlet        INT          NOT NULL AUTO_INCREMENT,
    nama_outlet      VARCHAR(150) NOT NULL,
    alamat_outlet    TEXT         NOT NULL,
    jam_operasional  VARCHAR(100) NOT NULL,
    rating_outlet    DECIMAL(3,1) NULL,
    no_telepon_outlet VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_outlet)
);

-- ============================================================
-- TABEL: MEJA
-- ============================================================
CREATE TABLE MEJA (
    id_meja     INT         NOT NULL AUTO_INCREMENT,
    id_outlet   INT         NULL,
    nomor_meja  VARCHAR(20) NOT NULL,
    tipe_meja   VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_meja),
    CONSTRAINT fk_meja_outlet
        FOREIGN KEY (id_outlet) REFERENCES OUTLET (id_outlet)
);

-- ============================================================
-- TABEL: STATUS_TRANSAKSI
-- ============================================================
CREATE TABLE STATUS_TRANSAKSI (
    id_status   INT          NOT NULL AUTO_INCREMENT,
    nama_status VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id_status)
);

-- ============================================================
-- TABEL: PROMO_VOUCHER
-- ============================================================
CREATE TABLE PROMO_VOUCHER (
    id_promo    INT          NOT NULL AUTO_INCREMENT,
    kode_promo  VARCHAR(50)  NOT NULL,
    status_aktif BOOLEAN     NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id_promo)
);

-- ============================================================
-- TABEL: TRANSAKSI
-- ============================================================
CREATE TABLE TRANSAKSI (
    id_transaksi    INT          NOT NULL AUTO_INCREMENT,
    id_pengguna     INT          NOT NULL,
    id_outlet       INT          NOT NULL,
    id_meja         INT          NOT NULL,
    id_promo        INT          NULL,
    id_status       INT          NOT NULL,
    nomor_invoice   VARCHAR(100) NOT NULL,
    tipe_pesanan    VARCHAR(50)  NOT NULL,
    catatan_global  TEXT         NULL,
    total_akhir     DECIMAL(12,2) NOT NULL DEFAULT 0,
    waktu_transaksi TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_transaksi),
    CONSTRAINT fk_transaksi_pengguna
        FOREIGN KEY (id_pengguna) REFERENCES PENGGUNA (id_pengguna),
    CONSTRAINT fk_transaksi_outlet
        FOREIGN KEY (id_outlet) REFERENCES OUTLET (id_outlet),
    CONSTRAINT fk_transaksi_meja
        FOREIGN KEY (id_meja) REFERENCES MEJA (id_meja),
    CONSTRAINT fk_transaksi_promo
        FOREIGN KEY (id_promo) REFERENCES PROMO_VOUCHER (id_promo),
    CONSTRAINT fk_transaksi_status
        FOREIGN KEY (id_status) REFERENCES STATUS_TRANSAKSI (id_status)
);

-- ============================================================
-- TABEL: PEMBAYARAN
-- ============================================================
CREATE TABLE PEMBAYARAN (
    id_pembayaran INT          NOT NULL AUTO_INCREMENT,
    id_transaksi  INT          NOT NULL,
    metode_bayar  VARCHAR(50)  NOT NULL,
    channel       VARCHAR(50)  NOT NULL,
    nominal       DECIMAL(12,2) NOT NULL,
    waktu_bayar   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pembayaran),
    CONSTRAINT fk_pembayaran_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES TRANSAKSI (id_transaksi)
);

-- ============================================================
-- TABEL: KOMPONEN_BIAYA
-- ============================================================
CREATE TABLE KOMPONEN_BIAYA (
    id_biaya     INT          NOT NULL AUTO_INCREMENT,
    id_transaksi INT          NOT NULL,
    jenis_biaya  VARCHAR(100) NOT NULL,
    nominal      DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_biaya),
    CONSTRAINT fk_komponen_biaya_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES TRANSAKSI (id_transaksi)
);

-- ============================================================
-- TABEL: KATEGORI_MENU
-- ============================================================
CREATE TABLE KATEGORI_MENU (
    id_kategori   INT          NOT NULL AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_kategori)
);

-- ============================================================
-- TABEL: ITEM_MENU
-- ============================================================
CREATE TABLE ITEM_MENU (
    id_item     INT           NOT NULL AUTO_INCREMENT,
    id_kategori INT           NOT NULL,
    nama_item   VARCHAR(150)  NOT NULL,
    harga       DECIMAL(12,2) NOT NULL,
    gambar_url  VARCHAR(255)  NULL,
    PRIMARY KEY (id_item),
    CONSTRAINT fk_item_menu_kategori
        FOREIGN KEY (id_kategori) REFERENCES KATEGORI_MENU (id_kategori)
);

-- ============================================================
-- TABEL: GRUP_KUSTOMISASI
-- ============================================================
CREATE TABLE GRUP_KUSTOMISASI (
    id_grup     INT          NOT NULL AUTO_INCREMENT,
    nama_grup   VARCHAR(100) NOT NULL,
    maks_pilihan INT         NOT NULL DEFAULT 1,
    PRIMARY KEY (id_grup)
);

-- ============================================================
-- TABEL: PILIHAN_KUSTOMISASI
-- ============================================================
CREATE TABLE PILIHAN_KUSTOMISASI (
    id_pilihan   INT          NOT NULL AUTO_INCREMENT,
    id_grup      INT          NOT NULL,
    nama_pilihan VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_pilihan),
    CONSTRAINT fk_pilihan_kustomisasi_grup
        FOREIGN KEY (id_grup) REFERENCES GRUP_KUSTOMISASI (id_grup)
);

-- ============================================================
-- TABEL: PAKET_MENU
-- ============================================================
CREATE TABLE PAKET_MENU (
    id_paket    INT           NOT NULL AUTO_INCREMENT,
    id_kategori INT           NOT NULL,
    nama_paket  VARCHAR(150)  NOT NULL,
    harga       DECIMAL(12,2) NOT NULL,
    gambar_url  VARCHAR(255)  NULL,
    PRIMARY KEY (id_paket),
    CONSTRAINT fk_paket_menu_kategori
        FOREIGN KEY (id_kategori) REFERENCES KATEGORI_MENU (id_kategori)
);

-- ============================================================
-- TABEL: DETAIL_PAKET
-- ============================================================
CREATE TABLE DETAIL_PAKET (
    id_detail_paket INT NOT NULL AUTO_INCREMENT,
    id_paket        INT NOT NULL,
    id_item         INT NOT NULL,
    kuantitas       INT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_detail_paket),
    CONSTRAINT fk_detail_paket_paket
        FOREIGN KEY (id_paket) REFERENCES PAKET_MENU (id_paket),
    CONSTRAINT fk_detail_paket_item
        FOREIGN KEY (id_item) REFERENCES ITEM_MENU (id_item)
);

-- ============================================================
-- TABEL: TRANSAKSI_DETAIL_ITEM
-- ============================================================
CREATE TABLE TRANSAKSI_DETAIL_ITEM (
    id_detail_item INT           NOT NULL AUTO_INCREMENT,
    id_item        INT           NOT NULL,
    id_transaksi   INT           NOT NULL,
    id_pilihan     INT           NOT NULL,
    catatan        TEXT          NULL,
    kuantitas      INT           NOT NULL DEFAULT 1,
    harga_satuan   DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_detail_item),
    CONSTRAINT fk_trx_detail_item_item
        FOREIGN KEY (id_item) REFERENCES ITEM_MENU (id_item),
    CONSTRAINT fk_trx_detail_item_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES TRANSAKSI (id_transaksi),
    CONSTRAINT fk_trx_detail_item_pilihan
        FOREIGN KEY (id_pilihan) REFERENCES PILIHAN_KUSTOMISASI (id_pilihan)
);

-- ============================================================
-- TABEL: TRANSAKSI_DETAIL_PAKET
-- ============================================================
CREATE TABLE TRANSAKSI_DETAIL_PAKET (
    id_detail_paket INT           NOT NULL AUTO_INCREMENT,
    id_transaksi    INT           NOT NULL,
    id_paket        INT           NOT NULL,
    catatan         TEXT          NULL,
    kuantitas       INT           NOT NULL DEFAULT 1,
    harga_satuan    DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_detail_paket),
    CONSTRAINT fk_trx_detail_paket_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES TRANSAKSI (id_transaksi),
    CONSTRAINT fk_trx_detail_paket_paket
        FOREIGN KEY (id_paket) REFERENCES PAKET_MENU (id_paket)
);
