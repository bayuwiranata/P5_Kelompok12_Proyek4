<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/_logic.php';

$base = '../';
$active = 'penugasan';
$pageTitle = 'Tambah penugasan';
$mode = 'create';

$d = penugasan_data_awal((string)($_GET['tugas'] ?? ''));
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$d, $err] = penugasan_validasi($conn, $_POST, null);
        if (!$err) {
            try {
                $conn->begin_transaction();
                $picSebelum = daftar_pic($conn, $d['ID_Tugas']);
                $id = next_id($conn, 'PENUGASAN', 'ID_Penugasan', 'PG');
                db_exec($conn,
                    "INSERT INTO PENUGASAN (ID_Penugasan, ID_Tugas, ID_Anggota, Mulai_Penugasan, Selesai_Penugasan, Status_Penugasan, Status_PIC)
                     VALUES (?, ?, ?, ?, ?, ?, ?)",
                    'ssssssi', [$id, $d['ID_Tugas'], $d['ID_Anggota'], $d['Mulai_Penugasan'],
                        $d['Selesai_Penugasan'] !== '' ? $d['Selesai_Penugasan'] : null,
                        $d['Status_Penugasan'], $d['Status_PIC']]);
                $picSesudah = daftar_pic($conn, $d['ID_Tugas']);
                if ($picSebelum !== $picSesudah) {
                    catat_riwayat_tugas($conn, $d['ID_Tugas'], 'Perubahan PIC', $picSebelum, $picSesudah);
                }
                $conn->commit();
                flash('ok', "Penugasan $id berhasil ditambahkan.");
                redirect('index.php');
            } catch (Throwable $e) {
                $conn->rollback();
                $err[] = 'Penyimpanan gagal: ' . $e->getMessage();
            }
        }
    }
}

$opsiTugas = penugasan_opsi_tugas($conn);
$opsiAnggota = penugasan_opsi_anggota($conn);

require __DIR__ . '/../layout/header.php';
?>
<h1>Tambah penugasan</h1>
<p class="sub">Tentukan anggota yang mengerjakan sebuah tugas.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
