<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/_logic.php';

$base = '../';
$active = 'tugas';
$pageTitle = 'Tambah tugas';
$mode = 'create';

$d = tugas_data_awal();
$pra = [];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$d, $pra, $err] = tugas_validasi($conn, $_POST, null);
        if (!$err) {
            try {
                $conn->begin_transaction();
                $id = next_id($conn, 'TUGAS', 'ID_Tugas', 'TG');
                db_exec($conn,
                    "INSERT INTO TUGAS (ID_Tugas, ID_Subdivisi, Nama_Tugas, Deskripsi_Tugas, Deadline, Status_Tugas)
                     VALUES (?, ?, ?, ?, ?, ?)",
                    'ssssss', [$id, $d['ID_Subdivisi'], $d['Nama_Tugas'], $d['Deskripsi_Tugas'] !== '' ? $d['Deskripsi_Tugas'] : null, $d['Deadline'], $d['Status_Tugas']]);
                foreach ($pra as $p) {
                    db_exec($conn, "INSERT INTO PRASYARAT_TUGAS (ID_Tugas, ID_Tugas_Prasyarat) VALUES (?, ?)", 'ss', [$id, $p]);
                }
                $conn->commit();
                flash('ok', "Tugas $id berhasil ditambahkan.");
                redirect('index.php');
            } catch (Throwable $e) {
                $conn->rollback();
                $err[] = 'Penyimpanan gagal: ' . $e->getMessage();
            }
        }
    }
}

$subdivisi = tugas_opsi_subdivisi($conn);
$opsiPrasyarat = tugas_opsi_prasyarat($conn, null);

require __DIR__ . '/../layout/header.php';
?>
<h1>Tambah tugas</h1>
<p class="sub">ID tugas dibuat otomatis oleh sistem.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
