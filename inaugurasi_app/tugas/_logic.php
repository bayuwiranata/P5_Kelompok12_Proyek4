<?php
function tugas_data_awal(): array
{
    return ['ID_Subdivisi' => '', 'Nama_Tugas' => '', 'Deskripsi_Tugas' => '', 'Deadline' => '', 'Status_Tugas' => 'Belum Dimulai'];
}

function tugas_opsi_subdivisi(mysqli $conn): array
{
    return db_all($conn,
        "SELECT sd.ID_Subdivisi, sd.Nama_Subdivisi, dv.Nama_Divisi
         FROM SUBDIVISI sd JOIN DIVISI dv ON sd.ID_Divisi = dv.ID_Divisi
         ORDER BY dv.Nama_Divisi, sd.Nama_Subdivisi");
}

function tugas_opsi_prasyarat(mysqli $conn, ?string $kecuali): array
{
    return db_all($conn,
        "SELECT ID_Tugas, Nama_Tugas FROM TUGAS WHERE ID_Tugas <> ? ORDER BY ID_Tugas",
        's', [$kecuali ?? '']);
}

// Cek apakah prasyarat baru membuat lingkaran (A butuh B, B butuh A)
function tugas_ada_siklus(mysqli $conn, string $idTugas, array $prasyarat): bool
{
    $adj = [];
    foreach (db_all($conn, "SELECT ID_Tugas, ID_Tugas_Prasyarat FROM PRASYARAT_TUGAS") as $r) {
        $adj[$r['ID_Tugas']][] = $r['ID_Tugas_Prasyarat'];
    }
    $dikunjungi = [];
    $antrian = $prasyarat;
    while ($antrian) {
        $x = array_pop($antrian);
        if ($x === $idTugas) {
            return true;
        }
        if (isset($dikunjungi[$x])) {
            continue;
        }
        $dikunjungi[$x] = true;
        foreach ($adj[$x] ?? [] as $y) {
            $antrian[] = $y;
        }
    }
    return false;
}

// Mengembalikan [data bersih, daftar prasyarat, daftar error]
function tugas_validasi(mysqli $conn, array $in, ?string $idSelf): array
{
    $d = [
        'ID_Subdivisi'    => trim((string)($in['ID_Subdivisi'] ?? '')),
        'Nama_Tugas'      => trim((string)($in['Nama_Tugas'] ?? '')),
        'Deskripsi_Tugas' => trim((string)($in['Deskripsi_Tugas'] ?? '')),
        'Deadline'        => trim((string)($in['Deadline'] ?? '')),
        'Status_Tugas'    => trim((string)($in['Status_Tugas'] ?? '')),
    ];
    $pra = array_values(array_unique(array_filter((array)($in['prasyarat'] ?? []), 'is_string')));
    $err = [];

    if ($d['ID_Subdivisi'] === '') {
        $err[] = 'Subdivisi wajib dipilih.';
    } elseif (!db_one($conn, "SELECT 1 FROM SUBDIVISI WHERE ID_Subdivisi = ?", 's', [$d['ID_Subdivisi']])) {
        $err[] = 'Subdivisi yang dipilih tidak ditemukan.';
    }

    if ($d['Nama_Tugas'] === '') {
        $err[] = 'Nama tugas wajib diisi.';
    } elseif (mb_strlen($d['Nama_Tugas']) > 100) {
        $err[] = 'Nama tugas maksimal 100 karakter.';
    }

    if ($d['Deadline'] === '') {
        $err[] = 'Deadline wajib diisi.';
    } elseif (!tanggal_valid($d['Deadline'])) {
        $err[] = 'Format deadline tidak valid.';
    }

    if (!in_array($d['Status_Tugas'], STATUS_TUGAS, true)) {
        $err[] = 'Status tugas tidak valid.';
    }

    foreach ($pra as $p) {
        if ($idSelf !== null && $p === $idSelf) {
            $err[] = 'Sebuah tugas tidak boleh menjadi prasyarat bagi dirinya sendiri.';
            break;
        }
        if (!db_one($conn, "SELECT 1 FROM TUGAS WHERE ID_Tugas = ?", 's', [$p])) {
            $err[] = 'Ada tugas prasyarat yang tidak ditemukan.';
            break;
        }
    }
    if (!$err && $idSelf !== null && tugas_ada_siklus($conn, $idSelf, $pra)) {
        $err[] = 'Prasyarat yang dipilih membentuk lingkaran ketergantungan (tugas saling menunggu).';
    }
    return [$d, $pra, $err];
}
