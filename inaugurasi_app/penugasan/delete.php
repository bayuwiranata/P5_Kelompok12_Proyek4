<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    flash('err', 'Permintaan hapus tidak valid.');
    redirect('index.php');
}

$id = (string)($_POST['id'] ?? '');
$p = db_one($conn, "SELECT ID_Tugas, Status_PIC FROM PENUGASAN WHERE ID_Penugasan = ?", 's', [$id]);
if (!$p) {
    flash('err', 'Penugasan tidak ditemukan.');
    redirect('index.php');
}

// PIC terakhir pada sebuah tugas tidak boleh dihapus
if ((int)$p['Status_PIC'] === 1) {
    $lain = db_one($conn,
        "SELECT COUNT(*) AS n FROM PENUGASAN WHERE ID_Tugas = ? AND Status_PIC = 1 AND ID_Penugasan <> ?",
        'ss', [$p['ID_Tugas'], $id]);
    if ((int)$lain['n'] === 0) {
        flash('err', 'Penugasan ini adalah satu-satunya PIC pada tugasnya. Tunjuk PIC lain dulu sebelum menghapus.');
        redirect('index.php');
    }
}

try {
    $conn->begin_transaction();
    $picSebelum = daftar_pic($conn, $p['ID_Tugas']);
    db_exec($conn, "DELETE FROM PENUGASAN WHERE ID_Penugasan = ?", 's', [$id]);
    $picSesudah = daftar_pic($conn, $p['ID_Tugas']);
    if ($picSebelum !== $picSesudah) {
        catat_riwayat_tugas($conn, $p['ID_Tugas'], 'Perubahan PIC', $picSebelum, $picSesudah);
    }
    $conn->commit();
    flash('ok', "Penugasan $id sudah dihapus.");
} catch (Throwable $e) {
    $conn->rollback();
    flash('err', 'Penghapusan gagal: ' . $e->getMessage());
}
redirect('index.php');
