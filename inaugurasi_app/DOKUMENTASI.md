# Dokumentasi Aplikasi Web - Proyek Fase 4

Kelompok 12 Basis Data P5
Bayu Chandra Wiranata (M0401251038), Stevanie Valencia (M0401251076), Gemilang Cahaya Ramadhan (M0401251120)

## Proses bisnis utama
**Pembagian tugas dan penugasan anggota panitia Inaugurasi SSD 62.**
Sekretaris atau koordinator subdivisi membuat tugas, menentukan tenggat dan tugas prasyaratnya, lalu menunjuk anggota panitia (satu di antaranya sebagai PIC). Perubahan status, tenggat, dan PIC tercatat otomatis di riwayat tugas, sesuai constraint bisnis pada Fase 1.

Tabel yang terlibat: `TUGAS`, `PENUGASAN`, `PRASYARAT_TUGAS`, `RIWAYAT_TUGAS`, dan tabel rujukan `SUBDIVISI`, `DIVISI`, `ANGGOTA_PANITIA`, `MAHASISWA`, `JABATAN`, `EVENT`.

## Fitur CRUD
| Menu | Create | Read | Update | Delete |
|---|---|---|---|---|
| Tugas | Tambah tugas + pilih prasyarat | Daftar (cari, filter subdivisi/status), halaman detail | Ubah data tugas dan prasyarat | Hapus dengan konfirmasi |
| Penugasan | Tambah penugasan anggota | Daftar (filter tugas/status) | Ubah anggota, tanggal, status, PIC | Hapus dengan konfirmasi |
| Riwayat | otomatis | Daftar riwayat perubahan | - | - |

Aturan yang dijaga aplikasi:
- Setiap tugas wajib punya minimal satu PIC (PIC terakhir tidak bisa dihapus atau dilepas).
- Seorang anggota tidak bisa ditugaskan dua kali pada tugas yang sama.
- Tanggal selesai tidak boleh lebih awal dari tanggal mulai.
- Tugas tidak boleh menjadi prasyarat bagi dirinya sendiri, dan prasyarat tidak boleh membentuk lingkaran.
- Tugas yang masih menjadi prasyarat tugas lain tidak bisa dihapus.
- Menghapus tugas ikut menghapus penugasan dan riwayatnya (dalam satu transaksi).

## Cara menjalankan
1. Pasang XAMPP (atau Laragon) dengan PHP 8 dan MySQL 8.0.16 ke atas. Versi ini perlu karena script Fase 3 memakai `CHECK`.
2. Impor script CREATE lalu script INSERT dari Proyek 3 (lihat `database/BACA_DULU.txt`).
3. Salin folder `inaugurasi_app` ke `htdocs`.
4. Sesuaikan host, user, dan password di `config/db.php` bila perlu.
5. Jalankan Apache dan MySQL, lalu buka `http://localhost/inaugurasi_app/`.

## Struktur folder
```
inaugurasi_app/
  config/db.php          koneksi mysqli
  config/functions.php   fungsi bantu (query, ID otomatis, CSRF, riwayat)
  layout/                header dan footer
  assets/style.css
  index.php              beranda
  riwayat.php            riwayat perubahan
  tugas/                 index, create, edit, delete, detail
  penugasan/             index, create, edit, delete
  database/              tempat file .sql
```

## Catatan teknis
Semua query memakai prepared statement mysqli. Form POST dilindungi token CSRF, dan hapus data hanya lewat POST. Pembuatan ID memakai format kode tetap seperti pada Fase 3 (TG0007, PG0008, RT0006).
