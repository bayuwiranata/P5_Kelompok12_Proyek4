<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/_logic.php';

$base = '../';
$active = 'penugasan';
$pageTitle = 'Ubah penugasan';
$mode = 'edit';

$id = (string)($_GET['id'] ?? '');
$lama = db_one($conn,
    "SELECT p.*, t.Nama_Tugas FROM PENUGASAN p JOIN TUGAS t ON p.ID_Tugas = t.ID_Tugas WHERE p.ID_Penugasan = ?",
    's', [$id]);
if (!$lama) {
    flash('err', 'Penugasan tidak ditemukan.');
    redirect('index.php');
}
$namaTugas = $lama['Nama_Tugas'];

$d = [
    'ID_Tugas'          => $lama['ID_Tugas'],
    'ID_Anggota'        => $lama['ID_Anggota'],
    'Mulai_Penugasan'   => $lama['Mulai_Penugasan'],
    'Selesai_Penugasan' => (string)$lama['Selesai_Penugasan'],
    'Status_Penugasan'  => $lama['Status_Penugasan'],
    'Status_PIC'        => (int)$lama['Status_PIC'],
];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $_POST['ID_Tugas'] = $lama['ID_Tugas']; // tugas tidak bisa dipindah dari halaman ini
        [$d, $err] = penugasan_validasi($conn, $_POST, $id);
        if (!$err) {
            try {
                $conn->begin_transaction();
                $picSebelum = daftar_pic($conn, $d['ID_Tugas']);
                db_exec($conn,
                    "UPDATE PENUGASAN SET ID_Anggota = ?, Mulai_Penugasan = ?, Selesai_Penugasan = ?, Status_Penugasan = ?, Status_PIC = ?
                     WHERE ID_Penugasan = ?",
                    'ssssis', [$d['ID_Anggota'], $d['Mulai_Penugasan'],
                        $d['Selesai_Penugasan'] !== '' ? $d['Selesai_Penugasan'] : null,
                        $d['Status_Penugasan'], $d['Status_PIC'], $id]);
                $picSesudah = daftar_pic($conn, $d['ID_Tugas']);
                if ($picSebelum !== $picSesudah) {
                    catat_riwayat_tugas($conn, $d['ID_Tugas'], 'Perubahan PIC', $picSebelum, $picSesudah);
                }
                $conn->commit();
                flash('ok', "Penugasan $id berhasil diperbarui.");
                redirect('index.php');
            } catch (Throwable $e) {
                $conn->rollback();
                $err[] = 'Penyimpanan gagal: ' . $e->getMessage();
            }
        }
    }
}

$opsiTugas = [];
$opsiAnggota = penugasan_opsi_anggota($conn, $lama['ID_Anggota']);

require __DIR__ . '/../layout/header.php';
?>
<h1>Ubah penugasan <?= h($id) ?></h1>
<p class="sub">Pergantian PIC akan dicatat di riwayat tugas.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
