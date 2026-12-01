<?php
// Variabel: $d, $pra, $err, $subdivisi, $opsiPrasyarat, $mode ('create'|'edit')
?>
<?php if ($err): ?>
    <div class="alert alert-err" role="alert">
        Data belum bisa disimpan:
        <ul><?php foreach ($err as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="isian" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="field">
        <label for="ID_Subdivisi">Subdivisi penanggung jawab</label>
        <select id="ID_Subdivisi" name="ID_Subdivisi" required>
            <option value="">-- pilih subdivisi --</option>
            <?php foreach ($subdivisi as $s): ?>
                <option value="<?= h($s['ID_Subdivisi']) ?>" <?= $d['ID_Subdivisi'] === $s['ID_Subdivisi'] ? 'selected' : '' ?>>
                    <?= h($s['Nama_Divisi'] . ' - ' . $s['Nama_Subdivisi']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="Nama_Tugas">Nama tugas</label>
        <input type="text" id="Nama_Tugas" name="Nama_Tugas" maxlength="100" required value="<?= h($d['Nama_Tugas']) ?>">
    </div>
    <div class="field">
        <label for="Deskripsi_Tugas">Deskripsi <span style="font-weight:400;color:var(--muted)">(boleh dikosongkan)</span></label>
        <textarea id="Deskripsi_Tugas" name="Deskripsi_Tugas"><?= h($d['Deskripsi_Tugas']) ?></textarea>
    </div>
    <div class="dua">
        <div class="field">
            <label for="Deadline">Deadline</label>
            <input type="date" id="Deadline" name="Deadline" required value="<?= h($d['Deadline']) ?>">
        </div>
        <div class="field">
            <label for="Status_Tugas">Status</label>
            <select id="Status_Tugas" name="Status_Tugas">
                <?php foreach (STATUS_TUGAS as $s): ?>
                    <option <?= $d['Status_Tugas'] === $s ? 'selected' : '' ?>><?= h($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="field">
        <label>Tugas prasyarat</label>
        <div class="kotak-cek">
            <?php foreach ($opsiPrasyarat as $o): ?>
                <label>
                    <input type="checkbox" name="prasyarat[]" value="<?= h($o['ID_Tugas']) ?>" <?= in_array($o['ID_Tugas'], $pra, true) ? 'checked' : '' ?>>
                    <?= h($o['ID_Tugas'] . ' - ' . $o['Nama_Tugas']) ?>
                </label>
            <?php endforeach; ?>
            <?php if (!$opsiPrasyarat): ?><span class="hint">Belum ada tugas lain.</span><?php endif; ?>
        </div>
        <div class="hint">Tugas yang harus selesai lebih dulu sebelum tugas ini dikerjakan. Boleh tidak memilih.</div>
    </div>
    <div class="tombol">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-ghost" href="index.php">Batal</a>
    </div>
</form>
