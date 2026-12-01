<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$base = '../';
$active = 'tugas';

$id = (string)($_GET['id'] ?? '');
$t = db_one($conn,
    "SELECT t.*, sd.Nama_Subdivisi, dv.Nama_Divisi
     FROM TUGAS t
     JOIN SUBDIVISI sd ON t.ID_Subdivisi = sd.ID_Subdivisi
     JOIN DIVISI dv ON sd.ID_Divisi = dv.ID_Divisi
     WHERE t.ID_Tugas = ?", 's', [$id]);
if (!$t) {
    flash('err', 'Tugas tidak ditemukan.');
    redirect('index.php');
}
$pageTitle = $t['Nama_Tugas'];

$penugasan = db_all($conn,
    "SELECT p.ID_Penugasan, m.Nama_Mahasiswa, j.Nama_Jabatan, p.Mulai_Penugasan, p.Selesai_Penugasan, p.Status_Penugasan, p.Status_PIC
     FROM PENUGASAN p
     JOIN ANGGOTA_PANITIA ap ON p.ID_Anggota = ap.ID_Anggota
     JOIN MAHASISWA m ON ap.NIM = m.NIM
     JOIN JABATAN j ON ap.ID_Jabatan = j.ID_Jabatan
     WHERE p.ID_Tugas = ? ORDER BY p.Status_PIC DESC, m.Nama_Mahasiswa", 's', [$id]);
$prasyarat = db_all($conn,
    "SELECT tp.ID_Tugas, tp.Nama_Tugas, tp.Status_Tugas FROM PRASYARAT_TUGAS pt
     JOIN TUGAS tp ON pt.ID_Tugas_Prasyarat = tp.ID_Tugas WHERE pt.ID_Tugas = ? ORDER BY tp.ID_Tugas", 's', [$id]);
$bergantung = db_all($conn,
    "SELECT tt.ID_Tugas, tt.Nama_Tugas, tt.Status_Tugas FROM PRASYARAT_TUGAS pt
     JOIN TUGAS tt ON pt.ID_Tugas = tt.ID_Tugas WHERE pt.ID_Tugas_Prasyarat = ? ORDER BY tt.ID_Tugas", 's', [$id]);
$riwayat = db_all($conn,
    "SELECT Jenis_Perubahan, Nilai_Lama, Nilai_Baru, Waktu_Perubahan FROM RIWAYAT_TUGAS
     WHERE ID_Tugas = ? ORDER BY Waktu_Perubahan DESC, ID_Riwayat_Tugas DESC", 's', [$id]);

require __DIR__ . '/../layout/header.php';
?>
<div class="judul">
    <div>
        <h1><?= h($t['Nama_Tugas']) ?></h1>
        <p class="sub" style="margin:0"><?= h($t['ID_Tugas']) ?></p>
    </div>
    <div class="tombol">
        <a class="btn" href="edit.php?id=<?= h($t['ID_Tugas']) ?>">Edit tugas</a>
        <a class="btn btn-ghost" href="index.php">Kembali</a>
    </div>
</div>

<div class="panel">
    <dl class="info">
        <dt>Divisi</dt><dd><?= h($t['Nama_Divisi']) ?></dd>
        <dt>Subdivisi</dt><dd><?= h($t['Nama_Subdivisi']) ?></dd>
        <dt>Deadline</dt><dd><?= h(tgl_indo($t['Deadline'])) ?></dd>
        <dt>Status</dt><dd><?= badge($t['Status_Tugas']) ?></dd>
        <dt>Deskripsi</dt><dd><?= $t['Deskripsi_Tugas'] ? nl2br(h($t['Deskripsi_Tugas'])) : '-' ?></dd>
        <dt>Prasyarat</dt>
        <dd><?php foreach ($prasyarat as $p): ?>
            <div><a href="detail.php?id=<?= h($p['ID_Tugas']) ?>"><?= h($p['Nama_Tugas']) ?></a> <?= badge($p['Status_Tugas']) ?></div>
        <?php endforeach; ?><?= $prasyarat ? '' : '-' ?></dd>
        <dt>Menjadi prasyarat bagi</dt>
        <dd><?php foreach ($bergantung as $p): ?>
            <div><a href="detail.php?id=<?= h($p['ID_Tugas']) ?>"><?= h($p['Nama_Tugas']) ?></a> <?= badge($p['Status_Tugas']) ?></div>
        <?php endforeach; ?><?= $bergantung ? '' : '-' ?></dd>
    </dl>
</div>

<div class="judul" style="margin-top:28px">
    <h2 style="margin:0">Penugasan anggota</h2>
    <a class="btn btn-ghost btn-kecil" href="../penugasan/create.php?tugas=<?= h($t['ID_Tugas']) ?>">Tambah penugasan</a>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Anggota</th><th>Jabatan</th><th>Peran</th><th>Mulai</th><th>Selesai</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($penugasan as $p): ?>
            <tr>
                <td><?= h($p['Nama_Mahasiswa']) ?></td>
                <td><?= h($p['Nama_Jabatan']) ?></td>
                <td><?= $p['Status_PIC'] ? '<span class="badge b-pic">PIC</span>' : 'Anggota' ?></td>
                <td><?= h(tgl_indo($p['Mulai_Penugasan'])) ?></td>
                <td><?= h(tgl_indo($p['Selesai_Penugasan'])) ?></td>
                <td><?= badge($p['Status_Penugasan']) ?></td>
                <td><a class="btn btn-ghost btn-kecil" href="../penugasan/edit.php?id=<?= h($p['ID_Penugasan']) ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$penugasan): ?><tr><td colspan="7" class="kosong">Belum ada anggota yang ditugaskan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<h2>Riwayat perubahan</h2>
<div class="panel">
    <?php foreach ($riwayat as $r): ?>
        <div class="riwayat-item">
            <?= h($r['Jenis_Perubahan']) ?>: <?= h($r['Nilai_Lama'] ?? '-') ?> &rarr; <?= h($r['Nilai_Baru'] ?? '-') ?>
            <div class="waktu"><?= h($r['Waktu_Perubahan']) ?></div>
        </div>
    <?php endforeach; ?>
    <?php if (!$riwayat): ?><div class="kosong">Belum ada perubahan tercatat.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
