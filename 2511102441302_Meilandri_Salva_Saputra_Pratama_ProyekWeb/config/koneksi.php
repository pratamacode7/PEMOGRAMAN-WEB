<?php

session_start();

$db = new PDO(
    'mysql:host=localhost;dbname=inventaris_web;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function q($sql, $arguments = [])
{
    global $db;

    $statement = $db->prepare($sql);
    $statement->execute($arguments);

    return $statement;
}

function nextItemCode($categoryId)
{
    global $db;

    if (!$db->inTransaction()) {
        throw new LogicException('Pembuatan kode barang harus berada dalam transaksi.');
    }

    $category = q(
        'SELECT prefix FROM kategori WHERE id = ? FOR UPDATE',
        [$categoryId]
    )->fetch();

    if (!$category) {
        throw new Exception('Kategori tidak ditemukan.');
    }

    $prefix = $category['prefix'];

    // Counter disimpan terpisah dari barang agar nomor tidak dipakai ulang setelah barang dihapus.
    q(
        'INSERT IGNORE INTO kode_barang_sequence (prefix, last_number) VALUES (?, 0)',
        [$prefix]
    );

    $sequence = q(
        'SELECT last_number FROM kode_barang_sequence WHERE prefix = ? FOR UPDATE',
        [$prefix]
    )->fetch();

    if (!$sequence) {
        throw new RuntimeException('Counter kode barang tidak tersedia.');
    }

    $lastNumber = (int) $sequence['last_number'];

    if ($lastNumber >= 4294967295) {
        throw new OverflowException('Nomor kode barang untuk prefix ini sudah mencapai batas.');
    }

    $number = $lastNumber + 1;

    q(
        'UPDATE kode_barang_sequence SET last_number = ? WHERE prefix = ?',
        [$number, $prefix]
    );

    return $prefix . str_pad(
        (string) $number,
        max(3, strlen((string) $number)),
        '0',
        STR_PAD_LEFT
    );
}

function token()
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf()
{
    if (!hash_equals(token(), $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token tidak valid.');
    }
}

function field()
{
    echo '<input type="hidden" name="csrf" value="' . e(token()) . '">';
}

function guard()
{
    if (empty($_SESSION['user'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function go($url)
{
    header('Location: ' . $url);
    exit;
}

function layout($title, $prefix = '../')
{
    $isAuthPage = in_array(
        $title,
        ['Masuk ke Inventaris', 'Buat akun Inventaris'],
        true
    );
    $pageClasses = [
        'Dashboard laboratorium' => 'dashboard-page',
        'Data aset laboratorium' => 'barang-page',
        'Kategori aset' => 'kategori-page',
        'Mutasi aset' => 'mutasi-page',
    ];
    $pageDescriptions = [
        'Dashboard laboratorium' => 'Pantau kondisi aset komputer dan aktivitas inventaris laboratorium.',
        'Data aset laboratorium' => 'Kelola aset komputer, periferal, jaringan, multimedia, dan aksesori.',
        'Kategori aset' => 'Atur kelompok aset agar inventaris laboratorium terorganisir.',
        'Mutasi aset' => 'Catat pergerakan aset dan telusuri riwayat stok laboratorium.',
    ];
    $bodyClass = $isAuthPage
        ? 'auth-page'
        : ($pageClasses[$title] ?? 'app-page');

    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | Inventaris</title>
        <link rel="stylesheet" href="<?= $prefix ?>assets/css/style.css">
    </head>
    <body class="<?= e($bodyClass) ?>">
        <header>
            <a class="brand" href="<?= $prefix ?>index.php">
                INVENTARIS<span> / LABORATORIUM KOMPUTER</span>
            </a>
            <nav>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a
                        href="<?= $prefix ?>pages/dashboard.php"
                        class="<?= $title === 'Dashboard laboratorium' ? 'active' : '' ?>"
                        <?= $title === 'Dashboard laboratorium' ? 'aria-current="page"' : '' ?>
                    >Dashboard</a>
                    <a
                        href="<?= $prefix ?>pages/kategori.php"
                        class="<?= $title === 'Kategori aset' ? 'active' : '' ?>"
                        <?= $title === 'Kategori aset' ? 'aria-current="page"' : '' ?>
                    >Kategori</a>
                    <a
                        href="<?= $prefix ?>pages/barang.php"
                        class="<?= $title === 'Data aset laboratorium' ? 'active' : '' ?>"
                        <?= $title === 'Data aset laboratorium' ? 'aria-current="page"' : '' ?>
                    >Aset</a>
                    <a
                        href="<?= $prefix ?>pages/mutasi.php"
                        class="<?= $title === 'Mutasi aset' ? 'active' : '' ?>"
                        <?= $title === 'Mutasi aset' ? 'aria-current="page"' : '' ?>
                    >Mutasi stok</a>
                    <form method="post" action="<?= $prefix ?>auth/logout.php">
                        <?php field(); ?>
                        <button class="ghost">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= $prefix ?>auth/login.php">Login</a>
                    <a href="<?= $prefix ?>auth/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
            <?php if (!$isAuthPage): ?>
                <div class="workspace-topbar">
                    <p class="workspace-breadcrumb">
                        <span>INVENTARIS</span>
                        <span aria-hidden="true">/</span>
                        <?= e($title) ?>
                    </p>
                    <div class="user-chip">
                        <span class="user-avatar"><?= e(strtoupper(substr($_SESSION['user'], 0, 1))) ?></span>
                        <span><?= e($_SESSION['user']) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($isAuthPage): ?>
                <section class="auth-intro">
                    <p class="eyebrow">SISTEM INFORMASI MANAJEMEN INVENTARIS</p>
                    <h1><?= e($title) ?></h1>
                    <p class="auth-copy">
                        Kelola aset laboratorium komputer, pantau ketersediaan,
                        dan catat setiap pergerakan stok dalam satu aplikasi.
                    </p>
                    <div class="auth-points">
                        <span>Data barang</span>
                        <span>Kontrol stok</span>
                        <span>Riwayat mutasi</span>
                    </div>
                </section>
            <?php else: ?>
                <div class="page-heading">
                    <p class="eyebrow">SISTEM INFORMASI LABORATORIUM KOMPUTER</p>
                    <h1><?= e($title) ?></h1>
                    <p class="page-description"><?= e($pageDescriptions[$title] ?? '') ?></p>
                </div>
            <?php endif; ?>
    <?php
}

function endpage()
{
    echo '</main><footer>Meilandri Salva Saputra Pratama - Sistem Informasi Manajemen Inventaris Laboratorium Komputer Berbasis Web</footer></body></html>';
}

function err($message)
{
    echo '<p class="error">' . e($message) . '</p>';
}
