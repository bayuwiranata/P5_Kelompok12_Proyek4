<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const EVENT_UTAMA = 'EV0001';
const STATUS_TUGAS = ['Belum Dimulai', 'Dalam Pengerjaan', 'Tertunda', 'Selesai', 'Dibatalkan'];
const STATUS_PENUGASAN = STATUS_TUGAS;

/* ---------- umum ---------- */
function h($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function ambil_flash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/* ---------- tanggal & tampilan ---------- */
function tanggal_valid(string $s): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $s);
    return $d && $d->format('Y-m-d') === $s;
}

function tgl_indo(?string $s): string
{
    if (!$s) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $d = DateTime::createFromFormat('Y-m-d', substr($s, 0, 10));
    return $d ? $d->format('j') . ' ' . $bulan[(int)$d->format('n')] . ' ' . $d->format('Y') : $s;
}

function badge(string $status): string
{
    $kelas = [
        'Belum Dimulai'    => 'b-abu',
        'Dalam Pengerjaan' => 'b-biru',
        'Tertunda'         => 'b-kuning',
        'Selesai'          => 'b-hijau',
        'Dibatalkan'       => 'b-merah',
    ][$status] ?? 'b-abu';
    return '<span class="badge ' . $kelas . '">' . h($status) . '</span>';
}

/* ---------- database ---------- */
function db_all(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

function db_one(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $rows = db_all($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function db_exec(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $n = $stmt->affected_rows;
    $stmt->close();
    return $n;
}

// ID berformat kode tetap 6 karakter, contoh TG0007 (prefix 2 huruf + 4 angka)
function next_id(mysqli $conn, string $tabel, string $kolom, string $prefix): string
{
    $row = db_one($conn, "SELECT MAX($kolom) AS m FROM $tabel");
    $n = ($row && $row['m'] !== null) ? (int)substr($row['m'], strlen($prefix)) : 0;
    return $prefix . str_pad((string)($n + 1), 6 - strlen($prefix), '0', STR_PAD_LEFT);
}

/* ---------- riwayat & PIC ---------- */
function daftar_pic(mysqli $conn, string $idTugas): string
{
    $r = db_one($conn,
        "SELECT GROUP_CONCAT(m.Nama_Mahasiswa ORDER BY m.Nama_Mahasiswa SEPARATOR ', ') AS d
         FROM PENUGASAN p
         JOIN ANGGOTA_PANITIA ap ON p.ID_Anggota = ap.ID_Anggota
         JOIN MAHASISWA m ON ap.NIM = m.NIM
         WHERE p.ID_Tugas = ? AND p.Status_PIC = 1",
        's', [$idTugas]);
    return $r['d'] ?? '-';
}

function catat_riwayat_tugas(mysqli $conn, string $idTugas, string $jenis, ?string $lama, ?string $baru): void
{
    $id = next_id($conn, 'RIWAYAT_TUGAS', 'ID_Riwayat_Tugas', 'RT');
    db_exec($conn,
        "INSERT INTO RIWAYAT_TUGAS (ID_Riwayat_Tugas, ID_Tugas, Jenis_Perubahan, Nilai_Lama, Nilai_Baru)
         VALUES (?, ?, ?, ?, ?)",
        'sssss', [$id, $idTugas, $jenis, $lama, $baru]);
}
