USE inaugurasi_statistika;

-- 1. Tabel EVENT
INSERT INTO EVENT (ID_Event, Nama_Event, Tanggal_Event, Deskripsi_Event, Status_Event) VALUES
('EV0001', 'Welcome Ceremony of Statistics and Data Science 62', '2026-09-12', 'Acara inaugurasi penyambutan mahasiswa baru Program Studi Statistika dan Sains Data IPB Angkatan 62.', 'Perencanaan'),
('EV0002', 'Pre-Event Bonding Statistika 62', '2026-08-29', 'Kegiatan keakraban awal sebelum malam puncak inaugurasi.', 'Selesai'),
('EV0003', 'First Gathering Angkatan 62', '2026-08-08', 'Pertemuan perdana angkatan 62 untuk pengenalan lingkungan kampus.', 'Selesai'),
('EV0004', 'Statistika Cup & Fun Games 62', '2026-08-22', 'Kegiatan olahraga dan permainan kelompok antar mahasiswa baru.', 'Selesai'),
('EV0005', 'After Party & Evaluasi Panitia 62', '2026-09-19', 'Kegiatan penutupan kepanitiaan dan evaluasi akhir rangkaian inaugurasi.', 'Ide');

-- 2. Tabel MAHASISWA
INSERT INTO MAHASISWA (NIM, Nama_Mahasiswa) VALUES
('M0401251038', 'Bayu Chandra Wiranata'),
('M0401251076', 'Stevanie Valencia'),
('M0401251120', 'Gemilang Cahaya Ramadhan'),
('M0401251001', 'Alya Putri Maharani'),
('M0401251015', 'Rizky Pratama Wijaya'),
('M0401251042', 'Nabila Khairunnisa'),
('M0401251134', 'Rafi Aditya Pratama'),
('M0401251152', 'Nadira Putri Anjani');

-- 3. Tabel DIVISI
INSERT INTO DIVISI (ID_Divisi, Nama_Divisi, Deskripsi_Divisi) VALUES
('DV0001', 'Badan Pengurus Harian', 'Mengkoordinasikan seluruh jalannya kepanitiaan, administrasi, dan keuangan event.'),
('DV0002', 'Acara', 'Merancang konsep acara, menyusun rundown, dan mengatur jalannya kegiatan.'),
('DV0003', 'Logistik dan Operasional', 'Menyediakan perlengkapan, konsumsi, dan kebutuhan teknis lapangan.'),
('DV0004', 'Publikasi dan Dokumentasi', 'Mengelola media sosial, desain visual, dan dokumentasi kegiatan.'),
('DV0005', 'Hubungan Masyarakat dan Sponsorship', 'Menjalin kerja sama dengan pihak eksternal, sponsor, dan pembicara tamu.');

-- 4. Tabel SUBDIVISI
INSERT INTO SUBDIVISI (ID_Subdivisi, ID_Divisi, Nama_Subdivisi, Deskripsi_Subdivisi) VALUES
('SD0001', 'DV0002', 'Konsep dan Rundown', 'Menyusun alur acara dan naskah MC.'),
('SD0002', 'DV0002', 'Talent dan Pengisi Acara', 'Mengkoordinasikan penampilan mahasiswa dan bintang tamu.'),
('SD0003', 'DV0003', 'Perlengkapan dan Dekorasi', 'Mengurus pengadaan alat audio visual dan dekorasi panggung.'),
('SD0004', 'DV0003', 'Konsumsi', 'Mengatur pengadaan makanan dan minuman panitia serta tamu.'),
('SD0005', 'DV0004', 'Desain dan Multimedia', 'Membuat poster, bumper video, dan kebutuhan grafis.');

-- 5. Tabel JABATAN
INSERT INTO JABATAN (ID_Jabatan, Nama_Jabatan, Deskripsi_Jabatan) VALUES
('JB0001', 'Ketua Pelaksana', 'Penanggung jawab utama seluruh rangkaian kegiatan event.'),
('JB0002', 'Bendahara', 'Mengelola anggaran, pencatatan pemasukan, dan pengeluaran dana.'),
('JB0003', 'Koordinator Subdivisi', 'Memimpin dan mengawasi kinerja anggota pada subdivisi terkait.'),
('JB0004', 'Staf Subdivisi', 'Melaksanakan tugas operasional sesuai pembagian kerja subdivisi.'),
('JB0005', 'Sekretaris', 'Mengelola administrasi surat-menyurat, notulensi rapat, dan presensi.');

-- 6. Tabel ANGGOTA_PANITIA
INSERT INTO ANGGOTA_PANITIA (ID_Anggota, NIM, ID_Event, ID_Subdivisi, ID_Jabatan, Tanggal_Bergabung, Status_Anggota) VALUES
('AP0001', 'M0401251038', 'EV0001', NULL, 'JB0001', '2026-07-01', 'Aktif'),
('AP0002', 'M0401251076', 'EV0001', NULL, 'JB0002', '2026-07-01', 'Aktif'),
('AP0003', 'M0401251120', 'EV0001', 'SD0001', 'JB0003', '2026-07-03', 'Aktif'),
('AP0004', 'M0401251001', 'EV0001', 'SD0003', 'JB0003', '2026-07-03', 'Aktif'),
('AP0005', 'M0401251015', 'EV0001', 'SD0001', 'JB0004', '2026-07-05', 'Aktif'),
('AP0006', 'M0401251042', 'EV0001', 'SD0004', 'JB0003', '2026-07-05', 'Aktif'),
('AP0007', 'M0401251134', 'EV0001', 'SD0005', 'JB0003', '2026-07-05', 'Aktif'),
('AP0008', 'M0401251152', 'EV0001', 'SD0002', 'JB0003', '2026-07-05', 'Aktif');

-- 7. Tabel ANGGARAN
INSERT INTO ANGGARAN (ID_Anggaran, ID_Event, Total_Anggaran) VALUES
('AG0001', 'EV0001', 15000000.00),
('AG0002', 'EV0002', 3000000.00),
('AG0003', 'EV0003', 1500000.00),
('AG0004', 'EV0004', 2500000.00),
('AG0005', 'EV0005', 2000000.00);

-- 8. Tabel TRANSAKSI_KEUANGAN
INSERT INTO TRANSAKSI_KEUANGAN (ID_Transaksi, ID_Event, Tanggal_Transaksi, Nominal, Keterangan) VALUES
('TK0001', 'EV0001', '2026-07-15', 5000000.00, 'Pencairan dana kas himpunan tahap pertama'),
('TK0002', 'EV0001', '2026-08-01', 7500000.00, 'Dana sponsor utama dari perusahaan teknologi data'),
('TK0003', 'EV0001', '2026-08-10', 2500000.00, 'Pembayaran DP sewa sound system dan lighting'),
('TK0004', 'EV0001', '2026-08-18', 1800000.00, 'Pembelian bahan dekorasi panggung dan photobooth'),
('TK0005', 'EV0001', '2026-08-25', 3200000.00, 'Pembayaran DP katering konsumsi peserta dan panitia'),
('TK0006', 'EV0001', '2026-08-28', 2500000.00, 'Kontribusi dana usaha dan penjualan merchandise angkatan'),
('TK0007', 'EV0001', '2026-09-02', 1500000.00, 'Sponsor pendukung dari alumni Statistika IPB'),
('TK0008', 'EV0001', '2026-09-04', 1000000.00, 'Dana hibah kemahasiswaan departemen'),
('TK0009', 'EV0001', '2026-09-06', 850000.00, 'Biaya transportasi angkut perlengkapan panggung'),
('TK0010', 'EV0001', '2026-09-08', 650000.00, 'Cetak banner, ID card panitia, dan buku panduan acara');

-- 9. Tabel KEGIATAN
INSERT INTO KEGIATAN (ID_Kegiatan, ID_Event, Nama_Kegiatan, Tanggal, Waktu_Mulai, Waktu_Selesai, Lokasi) VALUES
('KG0001', 'EV0001', 'Rapat Pleno Perdana Panitia', '2026-07-10', '19:00:00', '21:00:00', 'Ruang Kuliah FMIPA 101'),
('KG0002', 'EV0001', 'Rapat Koordinasi Teknis Lapangan', '2026-08-20', '19:30:00', '21:30:00', 'Auditorium CCR IPB'),
('KG0003', 'EV0001', 'Malam Puncak Inaugurasi Statistika 62', '2026-09-12', '18:00:00', '22:00:00', 'Graha Widya Wisuda (GWW) IPB'),
('KG0004', 'EV0001', 'Gladi Resik Inaugurasi', '2026-09-11', '13:00:00', '17:00:00', 'Graha Widya Wisuda (GWW) IPB'),
('KG0005', 'EV0001', 'Rapat Finalisasi Anggaran dan Sponsor', '2026-08-30', '19:00:00', '20:30:00', 'Zoom Meeting'),
('KG0006', 'EV0001', 'Rapat Evaluasi Persiapan H-7', '2026-09-05', '19:00:00', '21:00:00', 'Ruang Seminar Statistika'),
('KG0007', 'EV0001', 'Rapat Briefing Akhir Panitia H-1', '2026-09-11', '17:30:00', '19:00:00', 'Lobby Graha Widya Wisuda (GWW)'),
('KG0008', 'EV0001', 'Sesi Open Booth dan Pameran Karya 62', '2026-09-12', '15:00:00', '17:30:00', 'Selasar Graha Widya Wisuda (GWW)'),
('KG0009', 'EV0001', 'Technical Meeting Pengisi Acara', '2026-09-06', '10:00:00', '12:00:00', 'Auditorium Toyib Hadiwijaya'),
('KG0010', 'EV0001', 'Loading Barang dan Dekorasi Panggung', '2026-09-11', '08:00:00', '12:00:00', 'Graha Widya Wisuda (GWW) IPB');

-- 10. Tabel KEBUTUHAN_OPERASIONAL
INSERT INTO KEBUTUHAN_OPERASIONAL (ID_Kebutuhan, ID_Subdivisi, Nama_Kebutuhan, Jenis_Kebutuhan, Jumlah, Satuan, Status_Persiapan) VALUES
('KO0001', 'SD0003', 'Paket Sound System & Wireless Mic', 'Audio Visual', 1.00, 'paket', 'Siap'),
('KO0002', 'SD0003', 'Kain Backdrop & Bunga Dekorasi', 'Dekorasi', 15.00, 'meter', 'Dalam Persiapan'),
('KO0003', 'SD0004', 'Nasi Box Peserta & Panitia', 'Konsumsi', 250.00, 'kotak', 'Belum Disiapkan'),
('KO0004', 'SD0005', 'Banner Selamat Datang 3x1m', 'Percetakan', 2.00, 'buah', 'Siap'),
('KO0005', 'SD0003', 'Handy Talkie (HT) Koordinasi Lapangan', 'Komunikasi', 20.00, 'unit', 'Dalam Persiapan');

-- 11. Tabel TUGAS
INSERT INTO TUGAS (ID_Tugas, ID_Subdivisi, Nama_Tugas, Deskripsi_Tugas, Deadline, Status_Tugas) VALUES
('TG0001', 'SD0001', 'Menyusun Konsep Besar Acara', 'Menentukan tema utama dan segmentasi acara inaugurasi.', '2026-07-25', 'Selesai'),
('TG0002', 'SD0001', 'Menyusun Rundown Detail & Cue Card MC', 'Membuat tabel susunan acara per menit beserta naskah MC.', '2026-08-15', 'Dalam Pengerjaan'),
('TG0003', 'SD0003', 'Survei Vendor Sound System', 'Membandingkan harga dan kualitas minimal 3 vendor audio.', '2026-08-05', 'Selesai'),
('TG0004', 'SD0004', 'Finalisasi Jumlah Pesanan Konsumsi', 'Merekap data alergi dan jumlah pasti peserta yang hadir.', '2026-09-05', 'Belum Dimulai'),
('TG0005', 'SD0005', 'Desain Poster Utama dan Teaser Video', 'Membuat materi publikasi untuk Instagram dan grup angkatan.', '2026-08-10', 'Selesai'),
('TG0006', 'SD0002', 'Kurasi Penampilan Mahasiswa Angkatan 62', 'Menyeleksi bakat musik, tari, dan teater mahasiswa baru.', '2026-08-25', 'Dalam Pengerjaan');

-- 12. Tabel PRASYARAT_TUGAS
INSERT INTO PRASYARAT_TUGAS (ID_Tugas, ID_Tugas_Prasyarat) VALUES
('TG0002', 'TG0001'),
('TG0003', 'TG0001'),
('TG0004', 'TG0002'),
('TG0005', 'TG0001'),
('TG0006', 'TG0001');

-- 13. Tabel RIWAYAT_TUGAS
INSERT INTO RIWAYAT_TUGAS (ID_Riwayat_Tugas, ID_Tugas, Jenis_Perubahan, Nilai_Lama, Nilai_Baru, Waktu_Perubahan) VALUES
('RT0001', 'TG0001', 'Perubahan Status', 'Dalam Pengerjaan', 'Selesai', '2026-07-24 16:30:00'),
('RT0002', 'TG0002', 'Perubahan Deadline', '2026-08-10', '2026-08-15', '2026-08-08 10:15:00'),
('RT0003', 'TG0003', 'Perubahan Status', 'Dalam Pengerjaan', 'Selesai', '2026-08-04 14:00:00'),
('RT0004', 'TG0005', 'Perubahan Status', 'Dalam Pengerjaan', 'Selesai', '2026-08-09 20:45:00'),
('RT0005', 'TG0006', 'Perubahan Status', 'Belum Dimulai', 'Dalam Pengerjaan', '2026-08-12 09:30:00');

-- 14. Tabel PENUGASAN
INSERT INTO PENUGASAN (ID_Penugasan, ID_Tugas, ID_Anggota, Mulai_Penugasan, Selesai_Penugasan, Status_Penugasan, Status_PIC) VALUES
('PG0001', 'TG0001', 'AP0003', '2026-07-05', '2026-07-24', 'Selesai', 1),
('PG0002', 'TG0002', 'AP0003', '2026-07-26', NULL, 'Dalam Pengerjaan', 1),
('PG0003', 'TG0002', 'AP0005', '2026-07-26', NULL, 'Dalam Pengerjaan', 0),
('PG0004', 'TG0003', 'AP0004', '2026-07-12', '2026-08-04', 'Selesai', 1),
('PG0005', 'TG0004', 'AP0006', '2026-08-25', NULL, 'Belum Dimulai', 1),
('PG0006', 'TG0005', 'AP0007', '2026-07-26', '2026-08-09', 'Selesai', 1),
('PG0007', 'TG0006', 'AP0008', '2026-08-13', NULL, 'Dalam Pengerjaan', 1);

-- 15. Tabel KEHADIRAN
INSERT INTO KEHADIRAN (ID_Kehadiran, ID_Anggota, ID_Kegiatan, Status_Kehadiran, Waktu_Check_In) VALUES
('KH0001', 'AP0001', 'KG0001', 'Hadir', '2026-07-10 18:55:00'),
('KH0002', 'AP0002', 'KG0001', 'Hadir', '2026-07-10 18:58:00'),
('KH0003', 'AP0003', 'KG0001', 'Hadir', '2026-07-10 19:02:00'),
('KH0004', 'AP0004', 'KG0001', 'Izin', NULL),
('KH0005', 'AP0001', 'KG0002', 'Hadir', '2026-08-20 19:25:00'),
('KH0006', 'AP0003', 'KG0002', 'Hadir', '2026-08-20 19:30:00');

-- 16. Tabel RAPAT
INSERT INTO RAPAT (ID_Kegiatan) VALUES
('KG0001'),
('KG0002'),
('KG0005'),
('KG0006'),
('KG0007');

-- 17. Tabel KEGIATAN_ACARA
INSERT INTO KEGIATAN_ACARA (ID_Kegiatan) VALUES
('KG0003'),
('KG0004'),
('KG0008'),
('KG0009'),
('KG0010');

-- 18. Tabel RIWAYAT_KEGIATAN
INSERT INTO RIWAYAT_KEGIATAN (ID_Riwayat_Kegiatan, ID_Kegiatan, Jenis_Perubahan, Nilai_Lama, Nilai_Baru, Waktu_Perubahan) VALUES
('RK0001', 'KG0002', 'Perubahan Lokasi', 'Ruang Kuliah FMIPA 102', 'Auditorium CCR IPB', '2026-08-15 14:20:00'),
('RK0002', 'KG0003', 'Perubahan Waktu Mulai', '18:30:00', '18:00:00', '2026-08-18 09:00:00'),
('RK0003', 'KG0004', 'Perubahan Waktu Selesai', '16:30:00', '17:00:00', '2026-09-01 11:10:00'),
('RK0004', 'KG0006', 'Perubahan Lokasi', 'Kafe Botani', 'Ruang Seminar Statistika', '2026-09-02 15:40:00'),
('RK0005', 'KG0009', 'Perubahan Waktu Mulai', '09:00:00', '10:00:00', '2026-09-03 19:05:00');

-- 19. Tabel RUNDOWN_ITEM
INSERT INTO RUNDOWN_ITEM (ID_Kegiatan_Acara, No_Urut, Waktu_Mulai, Waktu_Selesai, Deskripsi_Acara) VALUES
('KG0003', 1, '18:00:00', '18:30:00', 'Open Gate dan Registrasi Peserta Angkatan 62'),
('KG0003', 2, '18:30:00', '19:00:00', 'Pembukaan oleh MC dan Sambutan Ketua Pelaksana serta Kaprodi'),
('KG0003', 3, '19:00:00', '20:30:00', 'Penampilan Kreativitas Mahasiswa dan Pengenalan Angkatan 62'),
('KG0003', 4, '20:30:00', '21:30:00', 'Penampilan Guest Star dan Penghargaan Nominasi Angkatan 62'),
('KG0003', 5, '21:30:00', '22:00:00', 'Sesi Foto Bersama, Doa Penutup, dan Penutupan Acara');

-- 20. Tabel PENGELUARAN
INSERT INTO PENGELUARAN (ID_Transaksi, Kategori_Pengeluaran) VALUES
('TK0003', 'Perlengkapan'),
('TK0004', 'Dekorasi'),
('TK0005', 'Konsumsi'),
('TK0009', 'Transportasi'),
('TK0010', 'Percetakan dan Administrasi');

-- 21. Tabel PENDAPATAN
INSERT INTO PENDAPATAN (ID_Transaksi, Sumber_Pendapatan) VALUES
('TK0001', 'Dana Kas Himpunan'),
('TK0002', 'Sponsor Utama'),
('TK0006', 'Dana Usaha dan Merchandise'),
('TK0007', 'Sponsor Alumni'),
('TK0008', 'Dana Hibah Departemen');
