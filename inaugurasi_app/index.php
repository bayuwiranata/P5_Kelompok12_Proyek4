<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$base = '';
$active = 'beranda';
$pageTitle = 'Beranda';

$event = db_one($conn, "SELECT Nama_Event, Tanggal_Event, Status_Event FROM `EVENT` WHERE ID_Event = ?", 's', [EVENT_UTAMA]);

$perStatus = array_fill_keys(STATUS_TUGAS, 0);
foreach (db_all($conn, "SELECT Status_Tugas, COUNT(*) AS n FROM TUGAS GROUP BY Status_Tugas") as $r) {
    $perStatus[$r['Status_Tugas']] = (int)$r['n'];
}
$totalTugas = array_sum($perStatus);

$anggota = db_one($conn,
    "SELECT COUNT(*) AS n FROM ANGGOTA_PANITIA WHERE ID_Event = ? AND Status_Anggota = 'Aktif'",
    's', [EVENT_UTAMA]);

$tanpaPic = db_all($conn,
    "SELECT t.ID_Tugas, t.Nama_Tugas FROM TUGAS t
     WHERE t.Status_Tugas <> 'Dibatalkan'
       AND NOT EXISTS (SELECT 1 FROM PENUGASAN p WHERE p.ID_Tugas = t.ID_Tugas AND p.Status_PIC = 1)");

$terdekat = db_all($conn,
    "SELECT t.ID_Tugas, t.Nama_Tugas, t.Deadline, t.Status_Tugas, sd.Nama_Subdivisi
     FROM TUGAS t JOIN SUBDIVISI sd ON t.ID_Subdivisi = sd.ID_Subdivisi
     WHERE t.Status_Tugas NOT IN ('Selesai', 'Dibatalkan')
     ORDER BY t.Deadline ASC, t.ID_Tugas ASC LIMIT 5");

$riwayat = db_all($conn,
    "SELECT r.Jenis_Perubahan, r.Nilai_Lama, r.Nilai_Baru, r.Waktu_Perubahan, t.Nama_Tugas
     FROM RIWAYAT_TUGAS r JOIN TUGAS t ON r.ID_Tugas = t.ID_Tugas
     ORDER BY r.Waktu_Perubahan DESC, r.ID_Riwayat_Tugas DESC LIMIT 5");

require __DIR__ . '/layout/header.php';
?>
<div class="judul">
    <div>
        <h1>Pembagian tugas panitia</h1>
        <p class="sub" style="margin:0">
            <?= $event ? h($event['Nama_Event']) . ' &middot; ' . h(tgl_indo($event['Tanggal_Event'])) . ' &middot; status ' . h($event['Status_Event']) : 'Data event belum tersedia.' ?>
        </p>
    </div>
    <div class="tombol">
        <a class="btn" href="tugas/create.php">Tambah tugas</a>
        <a class="btn btn-ghost" href="penugasan/create.php">Tambah penugasan</a>
    </div>
</div>

<div class="ringkas">
    <div class="panel"><div class="angka"><?= $totalTugas ?></div><div class="ket">Total tugas</div></div>
    <?php foreach ($perStatus as $s => $n): ?>
        <div class="panel"><div class="angka"><?= $n ?></div><div class="ket"><?= h($s) ?></div></div>
    <?php endforeach; ?>
    <div class="panel"><div class="angka"><?= (int)($anggota['n'] ?? 0) ?></div><div class="ket">Anggota panitia aktif</div></div>
</div>

<?php if ($tanpaPic): ?>
    <div class="alert alert-err" style="margin-top:16px">
        Tugas berikut belum punya PIC:
        <ul>
            <?php foreach ($tanpaPic as $t): ?>
                <li><a href="tugas/detail.php?id=<?= h($t['ID_Tugas']) ?>"><?= h($t['Nama_Tugas']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<h2>Tugas yang belum selesai (deadline terdekat)</h2>
<div class="table-wrap">
    <table>
        <thead><tr><th>Tugas</th><th>Subdivisi</th><th>Deadline</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($terdekat as $t): ?>
            <tr>
                <td><a href="tugas/detail.php?id=<?= h($t['ID_Tugas']) ?>"><?= h($t['Nama_Tugas']) ?></a></td>
                <td><?= h($t['Nama_Subdivisi']) ?></td>
                <td><?= h(tgl_indo($t['Deadline'])) ?></td>
                <td><?= badge($t['Status_Tugas']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$terdekat): ?><tr><td colspan="4" class="kosong">Semua tugas sudah selesai atau dibatalkan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<h2>Perubahan terbaru</h2>
<div class="panel">
    <?php foreach ($riwayat as $r): ?>
        <div class="riwayat-item">
            <strong><?= h($r['Nama_Tugas']) ?></strong> &mdash; <?= h($r['Jenis_Perubahan']) ?>:
            <?= h($r['Nilai_Lama'] ?? '-') ?> &rarr; <?= h($r['Nilai_Baru'] ?? '-') ?>
            <div class="waktu"><?= h($r['Waktu_Perubahan']) ?></div>
        </div>
    <?php endforeach; ?>
    <?php if (!$riwayat): ?><div class="kosong">Belum ada riwayat perubahan.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
