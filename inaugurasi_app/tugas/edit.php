<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/_logic.php';

$base = '../';
$active = 'tugas';
$pageTitle = 'Ubah tugas';
$mode = 'edit';

$id = (string)($_GET['id'] ?? '');
$lama = db_one($conn, "SELECT * FROM TUGAS WHERE ID_Tugas = ?", 's', [$id]);
if (!$lama) {
    flash('err', 'Tugas tidak ditemukan.');
    redirect('index.php');
}

$d = [
    'ID_Subdivisi'    => $lama['ID_Subdivisi'],
    'Nama_Tugas'      => $lama['Nama_Tugas'],
    'Deskripsi_Tugas' => (string)$lama['Deskripsi_Tugas'],
    'Deadline'        => $lama['Deadline'],
    'Status_Tugas'    => $lama['Status_Tugas'],
];
$pra = array_column(db_all($conn, "SELECT ID_Tugas_Prasyarat FROM PRASYARAT_TUGAS WHERE ID_Tugas = ?", 's', [$id]), 'ID_Tugas_Prasyarat');
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$d, $pra, $err] = tugas_validasi($conn, $_POST, $id);
        if (!$err) {
            try {
                $conn->begin_transaction();
                db_exec($conn,
                    "UPDATE TUGAS SET ID_Subdivisi = ?, Nama_Tugas = ?, Deskripsi_Tugas = ?, Deadline = ?, Status_Tugas = ?
                     WHERE ID_Tugas = ?",
                    'ssssss', [$d['ID_Subdivisi'], $d['Nama_Tugas'], $d['Deskripsi_Tugas'] !== '' ? $d['Deskripsi_Tugas'] : null, $d['Deadline'], $d['Status_Tugas'], $id]);

                // Perubahan status dan deadline wajib masuk riwayat
                if ($lama['Status_Tugas'] !== $d['Status_Tugas']) {
                    catat_riwayat_tugas($conn, $id, 'Perubahan Status', $lama['Status_Tugas'], $d['Status_Tugas']);
                }
                if ($lama['Deadline'] !== $d['Deadline']) {
                    catat_riwayat_tugas($conn, $id, 'Perubahan Deadline', $lama['Deadline'], $d['Deadline']);
                }

                db_exec($conn, "DELETE FROM PRASYARAT_TUGAS WHERE ID_Tugas = ?", 's', [$id]);
                foreach ($pra as $p) {
                    db_exec($conn, "INSERT INTO PRASYARAT_TUGAS (ID_Tugas, ID_Tugas_Prasyarat) VALUES (?, ?)", 'ss', [$id, $p]);
                }
                $conn->commit();
                flash('ok', "Tugas $id berhasil diperbarui.");
                redirect('index.php');
            } catch (Throwable $e) {
                $conn->rollback();
                $err[] = 'Penyimpanan gagal: ' . $e->getMessage();
            }
        }
    }
}

$subdivisi = tugas_opsi_subdivisi($conn);
$opsiPrasyarat = tugas_opsi_prasyarat($conn, $id);

require __DIR__ . '/../layout/header.php';
?>
<h1>Ubah tugas <?= h($id) ?></h1>
<p class="sub">Perubahan status dan deadline akan dicatat di riwayat.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
