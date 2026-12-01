<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$base = '../';
$active = 'tugas';
$pageTitle = 'Daftar tugas';

$q  = trim((string)($_GET['q'] ?? ''));
$fs = trim((string)($_GET['subdivisi'] ?? ''));
$fst = trim((string)($_GET['status'] ?? ''));

$rows = db_all($conn,
    "SELECT t.ID_Tugas, t.Nama_Tugas, t.Deadline, t.Status_Tugas, sd.Nama_Subdivisi,
        (SELECT GROUP_CONCAT(m.Nama_Mahasiswa ORDER BY m.Nama_Mahasiswa SEPARATOR ', ')
           FROM PENUGASAN p
           JOIN ANGGOTA_PANITIA ap ON p.ID_Anggota = ap.ID_Anggota
           JOIN MAHASISWA m ON ap.NIM = m.NIM
          WHERE p.ID_Tugas = t.ID_Tugas AND p.Status_PIC = 1) AS PIC,
        (SELECT GROUP_CONCAT(tp.Nama_Tugas ORDER BY tp.ID_Tugas SEPARATOR '; ')
           FROM PRASYARAT_TUGAS pt JOIN TUGAS tp ON pt.ID_Tugas_Prasyarat = tp.ID_Tugas
          WHERE pt.ID_Tugas = t.ID_Tugas) AS Prasyarat
     FROM TUGAS t
     JOIN SUBDIVISI sd ON t.ID_Subdivisi = sd.ID_Subdivisi
     WHERE (? = '' OR t.Nama_Tugas LIKE CONCAT('%', ?, '%'))
       AND (? = '' OR t.ID_Subdivisi = ?)
       AND (? = '' OR t.Status_Tugas = ?)
     ORDER BY t.Deadline ASC, t.ID_Tugas ASC",
    'ssssss', [$q, $q, $fs, $fs, $fst, $fst]);

$subdivisi = db_all($conn, "SELECT ID_Subdivisi, Nama_Subdivisi FROM SUBDIVISI ORDER BY Nama_Subdivisi");

require __DIR__ . '/../layout/header.php';
?>
<div class="judul">
    <div>
        <h1>Daftar tugas</h1>
        <p class="sub" style="margin:0"><?= count($rows) ?> tugas ditampilkan</p>
    </div>
    <a class="btn" href="create.php">Tambah tugas</a>
</div>

<form class="filter" method="get">
    <div><label for="q">Cari nama tugas</label><input type="text" id="q" name="q" value="<?= h($q) ?>"></div>
    <div>
        <label for="subdivisi">Subdivisi</label>
        <select id="subdivisi" name="subdivisi">
            <option value="">Semua</option>
            <?php foreach ($subdivisi as $s): ?>
                <option value="<?= h($s['ID_Subdivisi']) ?>" <?= $fs === $s['ID_Subdivisi'] ? 'selected' : '' ?>><?= h($s['Nama_Subdivisi']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua</option>
            <?php foreach (STATUS_TUGAS as $s): ?>
                <option <?= $fst === $s ? 'selected' : '' ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn" type="submit">Terapkan</button>
    <a class="btn btn-ghost" href="index.php">Reset</a>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>Tugas</th><th>Subdivisi</th><th>Deadline</th><th>Status</th><th>PIC</th><th>Prasyarat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['ID_Tugas']) ?></td>
                <td><a href="detail.php?id=<?= h($r['ID_Tugas']) ?>"><?= h($r['Nama_Tugas']) ?></a></td>
                <td><?= h($r['Nama_Subdivisi']) ?></td>
                <td><?= h(tgl_indo($r['Deadline'])) ?></td>
                <td><?= badge($r['Status_Tugas']) ?></td>
                <td><?= $r['PIC'] ? h($r['PIC']) : '<span class="badge b-merah">Belum ada</span>' ?></td>
                <td><?= $r['Prasyarat'] ? h($r['Prasyarat']) : '-' ?></td>
                <td>
                    <div class="aksi">
                        <a class="btn btn-ghost btn-kecil" href="edit.php?id=<?= h($r['ID_Tugas']) ?>">Edit</a>
                        <form method="post" action="delete.php" data-pesan="Hapus tugas &quot;<?= h($r['Nama_Tugas']) ?>&quot;? Penugasan dan riwayat tugas ini ikut terhapus."
                              onsubmit="return confirm(this.dataset.pesan);">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= h($r['ID_Tugas']) ?>">
                            <button class="btn btn-bahaya btn-kecil" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="8" class="kosong">Tidak ada tugas yang cocok. Ubah filter atau tambah tugas baru.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
