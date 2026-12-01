<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$base = '../';
$active = 'penugasan';
$pageTitle = 'Daftar penugasan';

$ft  = trim((string)($_GET['tugas'] ?? ''));
$fst = trim((string)($_GET['status'] ?? ''));

$rows = db_all($conn,
    "SELECT p.ID_Penugasan, p.ID_Tugas, t.Nama_Tugas, m.Nama_Mahasiswa, j.Nama_Jabatan,
            p.Mulai_Penugasan, p.Selesai_Penugasan, p.Status_Penugasan, p.Status_PIC
     FROM PENUGASAN p
     JOIN TUGAS t ON p.ID_Tugas = t.ID_Tugas
     JOIN ANGGOTA_PANITIA ap ON p.ID_Anggota = ap.ID_Anggota
     JOIN MAHASISWA m ON ap.NIM = m.NIM
     JOIN JABATAN j ON ap.ID_Jabatan = j.ID_Jabatan
     WHERE (? = '' OR p.ID_Tugas = ?) AND (? = '' OR p.Status_Penugasan = ?)
     ORDER BY p.ID_Tugas ASC, p.Status_PIC DESC, m.Nama_Mahasiswa ASC",
    'ssss', [$ft, $ft, $fst, $fst]);

$opsiTugas = db_all($conn, "SELECT ID_Tugas, Nama_Tugas FROM TUGAS ORDER BY ID_Tugas");

require __DIR__ . '/../layout/header.php';
?>
<div class="judul">
    <div>
        <h1>Daftar penugasan</h1>
        <p class="sub" style="margin:0"><?= count($rows) ?> penugasan ditampilkan</p>
    </div>
    <a class="btn" href="create.php">Tambah penugasan</a>
</div>

<form class="filter" method="get">
    <div>
        <label for="tugas">Tugas</label>
        <select id="tugas" name="tugas">
            <option value="">Semua</option>
            <?php foreach ($opsiTugas as $o): ?>
                <option value="<?= h($o['ID_Tugas']) ?>" <?= $ft === $o['ID_Tugas'] ? 'selected' : '' ?>><?= h($o['ID_Tugas'] . ' - ' . $o['Nama_Tugas']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua</option>
            <?php foreach (STATUS_PENUGASAN as $s): ?>
                <option <?= $fst === $s ? 'selected' : '' ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn" type="submit">Terapkan</button>
    <a class="btn btn-ghost" href="index.php">Reset</a>
</form>

<div class="table-wrap">
    <table>
        <thead><tr><th>ID</th><th>Tugas</th><th>Anggota</th><th>Peran</th><th>Mulai</th><th>Selesai</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['ID_Penugasan']) ?></td>
                <td><a href="../tugas/detail.php?id=<?= h($r['ID_Tugas']) ?>"><?= h($r['Nama_Tugas']) ?></a></td>
                <td><?= h($r['Nama_Mahasiswa']) ?><small><?= h($r['Nama_Jabatan']) ?></small></td>
                <td><?= $r['Status_PIC'] ? '<span class="badge b-pic">PIC</span>' : 'Anggota' ?></td>
                <td><?= h(tgl_indo($r['Mulai_Penugasan'])) ?></td>
                <td><?= h(tgl_indo($r['Selesai_Penugasan'])) ?></td>
                <td><?= badge($r['Status_Penugasan']) ?></td>
                <td>
                    <div class="aksi">
                        <a class="btn btn-ghost btn-kecil" href="edit.php?id=<?= h($r['ID_Penugasan']) ?>">Edit</a>
                        <form method="post" action="delete.php"
                              data-pesan="Hapus penugasan <?= h($r['Nama_Mahasiswa']) ?> pada tugas &quot;<?= h($r['Nama_Tugas']) ?>&quot;?"
                              onsubmit="return confirm(this.dataset.pesan);">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= h($r['ID_Penugasan']) ?>">
                            <button class="btn btn-bahaya btn-kecil" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="8" class="kosong">Tidak ada penugasan yang cocok dengan filter.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
