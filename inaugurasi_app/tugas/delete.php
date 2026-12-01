<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    flash('err', 'Permintaan hapus tidak valid.');
    redirect('index.php');
}

$id = (string)($_POST['id'] ?? '');
$tugas = db_one($conn, "SELECT Nama_Tugas FROM TUGAS WHERE ID_Tugas = ?", 's', [$id]);
if (!$tugas) {
    flash('err', 'Tugas tidak ditemukan.');
    redirect('index.php');
}

// Tugas yang masih menjadi prasyarat tugas lain tidak boleh dihapus
$tergantung = db_all($conn,
    "SELECT t.Nama_Tugas FROM PRASYARAT_TUGAS pt JOIN TUGAS t ON t.ID_Tugas = pt.ID_Tugas
     WHERE pt.ID_Tugas_Prasyarat = ?", 's', [$id]);
if ($tergantung) {
    $nama = implode(', ', array_column($tergantung, 'Nama_Tugas'));
    flash('err', "Tugas \"{$tugas['Nama_Tugas']}\" tidak bisa dihapus karena masih menjadi prasyarat bagi: $nama. Ubah prasyarat tugas tersebut dulu.");
    redirect('index.php');
}

try {
    $conn->begin_transaction();
    db_exec($conn, "DELETE FROM RIWAYAT_TUGAS WHERE ID_Tugas = ?", 's', [$id]);
    db_exec($conn, "DELETE FROM PENUGASAN WHERE ID_Tugas = ?", 's', [$id]);
    db_exec($conn, "DELETE FROM PRASYARAT_TUGAS WHERE ID_Tugas = ?", 's', [$id]);
    db_exec($conn, "DELETE FROM TUGAS WHERE ID_Tugas = ?", 's', [$id]);
    $conn->commit();
    flash('ok', "Tugas \"{$tugas['Nama_Tugas']}\" beserta penugasan dan riwayatnya sudah dihapus.");
} catch (Throwable $e) {
    $conn->rollback();
    flash('err', 'Penghapusan gagal: ' . $e->getMessage());
}
redirect('index.php');
