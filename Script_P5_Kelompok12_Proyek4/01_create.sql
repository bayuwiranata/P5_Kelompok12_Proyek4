-- CREATE DATABASE
-- Membuat Database
CREATE DATABASE inaugurasi_statistika;
USE inaugurasi_statistika; 
-- CREATE TABLE
-- 1. Tabel EVENT
CREATE TABLE EVENT (
    ID_Event CHAR(6) PRIMARY KEY NOT NULL,
    Nama_Event VARCHAR(100) NOT NULL,
    Tanggal_Event DATE NOT NULL,
    Deskripsi_Event TEXT,
    Status_Event VARCHAR(20) NOT NULL DEFAULT 'Ide' 
    CHECK (Status_Event IN ('Ide', 'Perencanaan', 'Berlangsung', 'Selesai', 'Dibatalkan'))
);

-- 2. Tabel MAHASISWA
CREATE TABLE MAHASISWA (
    NIM CHAR(11) PRIMARY KEY NOT NULL,
    Nama_Mahasiswa VARCHAR(100) NOT NULL
);

-- 3. Tabel DIVISI
CREATE TABLE DIVISI (
    ID_Divisi CHAR(6) PRIMARY KEY NOT NULL,
    Nama_Divisi VARCHAR(50) NOT NULL UNIQUE,
    Deskripsi_Divisi TEXT
);

-- 4. Tabel SUBDIVISI
CREATE TABLE SUBDIVISI (
    ID_Subdivisi CHAR(6) PRIMARY KEY NOT NULL,
    ID_Divisi CHAR(6) NOT NULL,
    Nama_Subdivisi VARCHAR(100) NOT NULL,
    Deskripsi_Subdivisi TEXT,
    FOREIGN KEY (ID_Divisi) REFERENCES DIVISI(ID_Divisi),
    UNIQUE (ID_Divisi, Nama_Subdivisi)
);

-- 5. Tabel JABATAN
CREATE TABLE JABATAN (
    ID_Jabatan CHAR(6) PRIMARY KEY NOT NULL,
    Nama_Jabatan VARCHAR(50) NOT NULL UNIQUE,
    Deskripsi_Jabatan TEXT
);

-- 6. Tabel ANGGOTA_PANITIA
CREATE TABLE ANGGOTA_PANITIA (
    ID_Anggota CHAR(6) PRIMARY KEY NOT NULL,
    NIM CHAR(11) NOT NULL,
    ID_Event CHAR(6) NOT NULL,
    ID_Subdivisi CHAR(6) NULL,
    ID_Jabatan CHAR(6) NOT NULL,
    Tanggal_Bergabung DATE NOT NULL,
    Status_Anggota VARCHAR(20) NOT NULL DEFAULT 'Aktif'
    CHECK (Status_Anggota IN ('Aktif', 'Nonaktif', 'Mengundurkan Diri')),
    FOREIGN KEY (NIM) REFERENCES MAHASISWA(NIM),
    FOREIGN KEY (ID_Event) REFERENCES EVENT(ID_Event),
    FOREIGN KEY (ID_Subdivisi) REFERENCES SUBDIVISI(ID_Subdivisi),
    FOREIGN KEY (ID_Jabatan) REFERENCES JABATAN(ID_Jabatan),
    UNIQUE (NIM, ID_Event)
);

-- 7. Tabel ANGGARAN
CREATE TABLE ANGGARAN (
    ID_Anggaran CHAR(6) PRIMARY KEY NOT NULL,
    ID_Event CHAR(6) NOT NULL UNIQUE,
    Total_Anggaran DECIMAL(15,2) NOT NULL CHECK (Total_Anggaran >= 0),
    FOREIGN KEY (ID_Event) REFERENCES EVENT(ID_Event)
);

-- 8. Tabel TRANSAKSI_KEUANGAN
CREATE TABLE TRANSAKSI_KEUANGAN (
    ID_Transaksi CHAR(6) PRIMARY KEY NOT NULL,
    ID_Event CHAR(6) NOT NULL,
    Tanggal_Transaksi DATE NOT NULL,
    Nominal DECIMAL(15,2) NOT NULL CHECK (Nominal > 0),
    Keterangan TEXT NOT NULL,
    FOREIGN KEY (ID_Event) REFERENCES EVENT(ID_Event)
);

-- 9. Tabel KEGIATAN
CREATE TABLE KEGIATAN (
    ID_Kegiatan CHAR(6) PRIMARY KEY NOT NULL,
    ID_Event CHAR(6) NOT NULL,
    Nama_Kegiatan VARCHAR(100) NOT NULL,
    Tanggal DATE NOT NULL,
    Waktu_Mulai TIME NOT NULL,
    Waktu_Selesai TIME NOT NULL,
    Lokasi VARCHAR(150) NOT NULL,

    CONSTRAINT chk_kegiatan_waktu
        CHECK (Waktu_Selesai > Waktu_Mulai),

    FOREIGN KEY (ID_Event) REFERENCES EVENT(ID_Event)
);

-- 10. Tabel KEBUTUHAN_OPERASIONAL
CREATE TABLE KEBUTUHAN_OPERASIONAL (
    ID_Kebutuhan CHAR(6) PRIMARY KEY NOT NULL,
    ID_Subdivisi CHAR(6) NOT NULL,
    Nama_Kebutuhan VARCHAR(100) NOT NULL,
    Jenis_Kebutuhan VARCHAR(50) NOT NULL,
    Jumlah DECIMAL(10,2) NOT NULL CHECK (Jumlah > 0),
    Satuan VARCHAR(30) NOT NULL,
    Status_Persiapan VARCHAR(20) NOT NULL DEFAULT 'Belum Disiapkan' 
   CHECK (Status_Persiapan IN ('Belum Disiapkan', 'Dalam Persiapan', 'Siap')),
    FOREIGN KEY (ID_Subdivisi) REFERENCES SUBDIVISI(ID_Subdivisi)
);

-- 11. Tabel TUGAS
CREATE TABLE TUGAS (
    ID_Tugas CHAR(6) PRIMARY KEY NOT NULL,
    ID_Subdivisi CHAR(6) NOT NULL,
    Nama_Tugas VARCHAR(100) NOT NULL,
    Deskripsi_Tugas TEXT,
    Deadline DATE NOT NULL,
    Status_Tugas VARCHAR(20) NOT NULL DEFAULT 'Belum Dimulai'
    CHECK (Status_Tugas IN ('Belum Dimulai', 'Dalam Pengerjaan', 'Tertunda', 'Selesai', 'Dibatalkan')),
    FOREIGN KEY (ID_Subdivisi) REFERENCES SUBDIVISI(ID_Subdivisi)
);

-- 12. Tabel PRASYARAT_TUGAS
CREATE TABLE PRASYARAT_TUGAS (
    ID_Tugas CHAR(6) NOT NULL,
    ID_Tugas_Prasyarat CHAR(6) NOT NULL,
    PRIMARY KEY (ID_Tugas, ID_Tugas_Prasyarat),
    FOREIGN KEY (ID_Tugas) REFERENCES TUGAS(ID_Tugas),
    FOREIGN KEY (ID_Tugas_Prasyarat) REFERENCES TUGAS(ID_Tugas)
);

-- 13. Tabel RIWAYAT_TUGAS
CREATE TABLE RIWAYAT_TUGAS (
    ID_Riwayat_Tugas CHAR(6) PRIMARY KEY NOT NULL,
    ID_Tugas CHAR(6) NOT NULL,
    Jenis_Perubahan VARCHAR(50) NOT NULL,
    Nilai_Lama TEXT,
    Nilai_Baru TEXT,
    Waktu_Perubahan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ID_Tugas) REFERENCES TUGAS(ID_Tugas)
);

-- 14. Tabel PENUGASAN
CREATE TABLE PENUGASAN (
    ID_Penugasan CHAR(6) PRIMARY KEY NOT NULL,
    ID_Tugas CHAR(6) NOT NULL,
    ID_Anggota CHAR(6) NOT NULL,
    Mulai_Penugasan DATE NOT NULL,
    Selesai_Penugasan DATE,
    Status_Penugasan VARCHAR(20) NOT NULL DEFAULT 'Belum Dimulai'
        CHECK (Status_Penugasan IN (
            'Belum Dimulai',
            'Dalam Pengerjaan',
            'Tertunda',
            'Selesai',
            'Dibatalkan'
        )),
    Status_PIC BOOLEAN NOT NULL DEFAULT 0
        CHECK (Status_PIC IN (0,1)),

    CONSTRAINT chk_penugasan_tanggal
        CHECK (
            Selesai_Penugasan IS NULL
            OR Selesai_Penugasan >= Mulai_Penugasan
        ),

    FOREIGN KEY (ID_Tugas) REFERENCES TUGAS(ID_Tugas),
    FOREIGN KEY (ID_Anggota) REFERENCES ANGGOTA_PANITIA(ID_Anggota)
);

-- 15. Tabel KEHADIRAN
CREATE TABLE KEHADIRAN (
    ID_Kehadiran CHAR(6) PRIMARY KEY NOT NULL,
    ID_Anggota CHAR(6) NOT NULL,
    ID_Kegiatan CHAR(6) NOT NULL,
    Status_Kehadiran VARCHAR(20) NOT NULL CHECK (Status_Kehadiran IN ('Hadir', 'Izin', 'Sakit', 'Alpa')),
    Waktu_Check_In DATETIME,
    FOREIGN KEY (ID_Anggota) REFERENCES ANGGOTA_PANITIA(ID_Anggota),
    FOREIGN KEY (ID_Kegiatan) REFERENCES KEGIATAN(ID_Kegiatan),
    UNIQUE (ID_Anggota, ID_Kegiatan)
);

-- 16. Tabel RAPAT
CREATE TABLE RAPAT (
    ID_Kegiatan CHAR(6) PRIMARY KEY NOT NULL,
    FOREIGN KEY (ID_Kegiatan) REFERENCES KEGIATAN(ID_Kegiatan)
);

-- 17. Tabel KEGIATAN_ACARA
CREATE TABLE KEGIATAN_ACARA (
    ID_Kegiatan CHAR(6) PRIMARY KEY NOT NULL,
    FOREIGN KEY (ID_Kegiatan) REFERENCES KEGIATAN(ID_Kegiatan)
);

-- 18. Tabel RIWAYAT_KEGIATAN
CREATE TABLE RIWAYAT_KEGIATAN (
    ID_Riwayat_Kegiatan CHAR(6) PRIMARY KEY NOT NULL,
    ID_Kegiatan CHAR(6) NOT NULL,
    Jenis_Perubahan VARCHAR(50) NOT NULL,
    Nilai_Lama TEXT,
    Nilai_Baru TEXT,
    Waktu_Perubahan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ID_Kegiatan) REFERENCES KEGIATAN(ID_Kegiatan)
);

-- 19. Tabel RUNDOWN_ITEM
CREATE TABLE RUNDOWN_ITEM (
    ID_Kegiatan_Acara CHAR(6) NOT NULL,
    No_Urut INT NOT NULL CHECK (No_Urut > 0),
    Waktu_Mulai TIME NOT NULL,
    Waktu_Selesai TIME NOT NULL,
    Deskripsi_Acara TEXT NOT NULL,

    PRIMARY KEY (ID_Kegiatan_Acara, No_Urut),

    CONSTRAINT chk_rundown_waktu
        CHECK (Waktu_Selesai > Waktu_Mulai),

    FOREIGN KEY (ID_Kegiatan_Acara)
        REFERENCES KEGIATAN_ACARA(ID_Kegiatan)
);

-- 20. Tabel PENGELUARAN
CREATE TABLE PENGELUARAN (
    ID_Transaksi CHAR(6) PRIMARY KEY NOT NULL,
    Kategori_Pengeluaran VARCHAR(50) NOT NULL,
    FOREIGN KEY (ID_Transaksi) REFERENCES TRANSAKSI_KEUANGAN(ID_Transaksi)
);

-- 21. Tabel PENDAPATAN
CREATE TABLE PENDAPATAN (
    ID_Transaksi CHAR(6) PRIMARY KEY NOT NULL,
    Sumber_Pendapatan VARCHAR(100) NOT NULL,
    FOREIGN KEY (ID_Transaksi) REFERENCES TRANSAKSI_KEUANGAN(ID_Transaksi)
);


-- =====================================================
-- 22. INDEX TAMBAHAN
-- Index dibuat untuk mendukung kolom yang digunakan pada
-- kondisi JOIN, WHERE, dan pengurutan dalam Mission Objectives.
-- =====================================================

-- Mendukung pencarian anggota berdasarkan event dan status keanggotaan.
CREATE INDEX idx_anggota_event_status
ON ANGGOTA_PANITIA (ID_Event, Status_Anggota);

-- Mendukung pencarian penugasan berdasarkan tugas dan status PIC.
CREATE INDEX idx_penugasan_tugas_pic
ON PENUGASAN (ID_Tugas, Status_PIC);

-- Mendukung pengurutan daftar tugas berdasarkan deadline.
CREATE INDEX idx_tugas_deadline_status
ON TUGAS (Deadline, Status_Tugas);

-- Mendukung pencarian kebutuhan berdasarkan status persiapan dan subdivisi.
CREATE INDEX idx_kebutuhan_status_subdivisi
ON KEBUTUHAN_OPERASIONAL (Status_Persiapan, ID_Subdivisi);
