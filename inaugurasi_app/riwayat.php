<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$base = '';
$active = 'riwayat';
$pageTitle = 'Riwayat perubahan tugas';

$rows = db_all($conn,
    "SELECT r.ID_Riwayat_Tugas, r.ID_Tugas, t.Nama_Tugas, r.Jenis_Perubahan, r.Nilai_Lama, r.Nilai_Baru, r.Waktu_Perubahan
     FROM RIWAYAT_TUGAS r JOIN TUGAS t ON r.ID_Tugas = t.ID_Tugas
     ORDER BY r.Waktu_Perubahan DESC, r.ID_Riwayat_Tugas DESC");

require __DIR__ . '/layout/header.php';
?>
<h1>Riwayat perubahan tugas</h1>
<p class="sub">Perubahan status, deadline, dan PIC tercatat otomatis setiap kali data tugas atau penugasan diubah.</p>
<div class="table-wrap">
    <table>
        <thead><tr><th>Waktu</th><th>Tugas</th><th>Jenis perubahan</th><th>Nilai lama</th><th>Nilai baru</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['Waktu_Perubahan']) ?></td>
                <td><a href="tugas/detail.php?id=<?= h($r['ID_Tugas']) ?>"><?= h($r['Nama_Tugas']) ?></a></td>
                <td><?= h($r['Jenis_Perubahan']) ?></td>
                <td><?= h($r['Nilai_Lama'] ?? '-') ?></td>
                <td><?= h($r['Nilai_Baru'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="5" class="kosong">Belum ada riwayat.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
