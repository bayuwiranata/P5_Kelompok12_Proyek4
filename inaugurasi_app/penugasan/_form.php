<?php
// Variabel: $d, $err, $opsiTugas, $opsiAnggota, $mode ('create'|'edit'), $namaTugas (edit)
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
        <label for="ID_Tugas">Tugas</label>
        <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="ID_Tugas" value="<?= h($d['ID_Tugas']) ?>">
            <input type="text" id="ID_Tugas" value="<?= h($d['ID_Tugas'] . ' - ' . $namaTugas) ?>" disabled>
        <?php else: ?>
            <select id="ID_Tugas" name="ID_Tugas" required>
                <option value="">-- pilih tugas --</option>
                <?php foreach ($opsiTugas as $o): ?>
                    <option value="<?= h($o['ID_Tugas']) ?>" <?= $d['ID_Tugas'] === $o['ID_Tugas'] ? 'selected' : '' ?>>
                        <?= h($o['ID_Tugas'] . ' - ' . $o['Nama_Tugas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </div>
    <div class="field">
        <label for="ID_Anggota">Anggota panitia</label>
        <select id="ID_Anggota" name="ID_Anggota" required>
            <option value="">-- pilih anggota --</option>
            <?php foreach ($opsiAnggota as $a): ?>
                <option value="<?= h($a['ID_Anggota']) ?>" <?= $d['ID_Anggota'] === $a['ID_Anggota'] ? 'selected' : '' ?>>
                    <?= h($a['Nama_Mahasiswa'] . ' (' . $a['Nama_Jabatan'] . ', ' . $a['Unit'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="dua">
        <div class="field">
            <label for="Mulai_Penugasan">Mulai</label>
            <input type="date" id="Mulai_Penugasan" name="Mulai_Penugasan" required value="<?= h($d['Mulai_Penugasan']) ?>">
        </div>
        <div class="field">
            <label for="Selesai_Penugasan">Selesai <span style="font-weight:400;color:var(--muted)">(opsional)</span></label>
            <input type="date" id="Selesai_Penugasan" name="Selesai_Penugasan" value="<?= h($d['Selesai_Penugasan']) ?>">
        </div>
    </div>
    <div class="field">
        <label for="Status_Penugasan">Status penugasan</label>
        <select id="Status_Penugasan" name="Status_Penugasan">
            <?php foreach (STATUS_PENUGASAN as $s): ?>
                <option <?= $d['Status_Penugasan'] === $s ? 'selected' : '' ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label class="cek" for="Status_PIC" style="font-weight:400">
            <input type="checkbox" id="Status_PIC" name="Status_PIC" value="1" <?= $d['Status_PIC'] ? 'checked' : '' ?>>
            Jadikan penanggung jawab (PIC) tugas ini
        </label>
        <div class="hint">Setiap tugas harus punya minimal satu PIC. Perubahan PIC dicatat di riwayat.</div>
    </div>
    <div class="tombol">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-ghost" href="index.php">Batal</a>
    </div>
</form>
