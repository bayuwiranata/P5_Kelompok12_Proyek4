<?php
// Variabel yang dipakai: $pageTitle, $base (prefix path), $active (menu aktif)
$flash = ambil_flash();
$menu = [
    'beranda'   => ['Beranda', 'index.php'],
    'tugas'     => ['Tugas', 'tugas/index.php'],
    'penugasan' => ['Penugasan', 'penugasan/index.php'],
    'riwayat'   => ['Riwayat', 'riwayat.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ?? 'Beranda') ?> - Panitia Inaugurasi SSD 62</title>
    <link rel="stylesheet" href="<?= h($base) ?>assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="wrap bar">
        <a class="brand" href="<?= h($base) ?>index.php">Panitia Inaugurasi SSD 62</a>
        <nav aria-label="Menu utama">
            <?php foreach ($menu as $k => [$label, $href]): ?>
                <a href="<?= h($base . $href) ?>" class="<?= ($active ?? '') === $k ? 'aktif' : '' ?>"><?= h($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="wrap">
<?php if ($flash): ?>
    <div class="alert alert-<?= h($flash['type']) ?>" role="status"><?= h($flash['msg']) ?></div>
<?php endif; ?>
