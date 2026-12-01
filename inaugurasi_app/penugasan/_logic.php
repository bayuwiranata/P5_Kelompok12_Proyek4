<?php
function penugasan_data_awal(string $tugas = ''): array
{
    return [
        'ID_Tugas'          => $tugas,
        'ID_Anggota'        => '',
        'Mulai_Penugasan'   => date('Y-m-d'),
        'Selesai_Penugasan' => '',
        'Status_Penugasan'  => 'Belum Dimulai',
        'Status_PIC'        => 0,
    ];
}

function penugasan_opsi_tugas(mysqli $conn): array
{
    return db_all($conn, "SELECT ID_Tugas, Nama_Tugas FROM TUGAS ORDER BY ID_Tugas");
}

// Anggota aktif pada event utama; $sertakan = anggota yang sedang diedit (tetap ditampilkan walau tidak aktif)
function penugasan_opsi_anggota(mysqli $conn, ?string $sertakan = null): array
{
    $sql = "SELECT ap.ID_Anggota, m.Nama_Mahasiswa, j.Nama_Jabatan, COALESCE(sd.Nama_Subdivisi, 'BPH') AS Unit
            FROM ANGGOTA_PANITIA ap
            JOIN MAHASISWA m ON ap.NIM = m.NIM
            JOIN JABATAN j ON ap.ID_Jabatan = j.ID_Jabatan
            LEFT JOIN SUBDIVISI sd ON ap.ID_Subdivisi = sd.ID_Subdivisi";
    $rows = db_all($conn, $sql . " WHERE ap.ID_Event = ? AND ap.Status_Anggota = 'Aktif' ORDER BY m.Nama_Mahasiswa", 's', [EVENT_UTAMA]);
    if ($sertakan !== null && !in_array($sertakan, array_column($rows, 'ID_Anggota'), true)) {
        $extra = db_one($conn, $sql . " WHERE ap.ID_Anggota = ?", 's', [$sertakan]);
        if ($extra) {
            $rows[] = $extra;
        }
    }
    return $rows;
}

// Mengembalikan [data bersih, daftar error]
function penugasan_validasi(mysqli $conn, array $in, ?string $idSelf): array
{
    $d = [
        'ID_Tugas'          => trim((string)($in['ID_Tugas'] ?? '')),
        'ID_Anggota'        => trim((string)($in['ID_Anggota'] ?? '')),
        'Mulai_Penugasan'   => trim((string)($in['Mulai_Penugasan'] ?? '')),
        'Selesai_Penugasan' => trim((string)($in['Selesai_Penugasan'] ?? '')),
        'Status_Penugasan'  => trim((string)($in['Status_Penugasan'] ?? '')),
        'Status_PIC'        => isset($in['Status_PIC']) ? 1 : 0,
    ];
    $err = [];

    $tugasAda = false;
    if ($d['ID_Tugas'] === '') {
        $err[] = 'Tugas wajib dipilih.';
    } elseif (!db_one($conn, "SELECT 1 FROM TUGAS WHERE ID_Tugas = ?", 's', [$d['ID_Tugas']])) {
        $err[] = 'Tugas yang dipilih tidak ditemukan.';
    } else {
        $tugasAda = true;
    }

    $anggotaAda = false;
    if ($d['ID_Anggota'] === '') {
        $err[] = 'Anggota wajib dipilih.';
    } elseif (!db_one($conn, "SELECT 1 FROM ANGGOTA_PANITIA WHERE ID_Anggota = ?", 's', [$d['ID_Anggota']])) {
        $err[] = 'Anggota yang dipilih tidak ditemukan.';
    } else {
        $anggotaAda = true;
    }

    $mulaiOk = false;
    if ($d['Mulai_Penugasan'] === '') {
        $err[] = 'Tanggal mulai wajib diisi.';
    } elseif (!tanggal_valid($d['Mulai_Penugasan'])) {
        $err[] = 'Format tanggal mulai tidak valid.';
    } else {
        $mulaiOk = true;
    }

    if ($d['Selesai_Penugasan'] !== '') {
        if (!tanggal_valid($d['Selesai_Penugasan'])) {
            $err[] = 'Format tanggal selesai tidak valid.';
        } elseif ($mulaiOk && $d['Selesai_Penugasan'] < $d['Mulai_Penugasan']) {
            $err[] = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
        }
    }

    if (!in_array($d['Status_Penugasan'], STATUS_PENUGASAN, true)) {
        $err[] = 'Status penugasan tidak valid.';
    }

    if ($tugasAda && $anggotaAda) {
        $dup = db_one($conn,
            "SELECT 1 FROM PENUGASAN WHERE ID_Tugas = ? AND ID_Anggota = ? AND ID_Penugasan <> ?",
            'sss', [$d['ID_Tugas'], $d['ID_Anggota'], $idSelf ?? '']);
        if ($dup) {
            $err[] = 'Anggota ini sudah ditugaskan pada tugas yang sama.';
        }
    }

    // Aturan bisnis: setiap tugas wajib punya minimal satu PIC
    if ($tugasAda && !$d['Status_PIC']) {
        $lain = db_one($conn,
            "SELECT COUNT(*) AS n FROM PENUGASAN WHERE ID_Tugas = ? AND Status_PIC = 1 AND ID_Penugasan <> ?",
            'ss', [$d['ID_Tugas'], $idSelf ?? '']);
        if ((int)$lain['n'] === 0) {
            $err[] = 'Tugas ini belum punya PIC lain, jadi penugasan ini harus ditandai sebagai PIC.';
        }
    }
    return [$d, $err];
}
