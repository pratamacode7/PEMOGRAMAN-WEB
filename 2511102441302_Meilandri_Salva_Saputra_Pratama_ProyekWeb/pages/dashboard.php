<?php

require '../config/koneksi.php';
guard();

layout('Dashboard laboratorium');
?>

<p class="welcome-message">
    Selamat datang kembali, <strong><?= e($_SESSION['user']) ?></strong>.
    Berikut kondisi aset laboratorium saat ini.
</p>

<section class="stats">
    <?php
    $summaries = [
        [
            'label' => 'Total jenis barang',
            'sql' => 'SELECT COUNT(*) FROM barang',
        ],
        [
            'label' => 'Total unit barang',
            'sql' => 'SELECT COALESCE(SUM(stok), 0) FROM barang',
        ],
        [
            'label' => 'Total kategori',
            'sql' => 'SELECT COUNT(*) FROM kategori',
        ],
        [
            'label' => 'Stok menipis',
            'sql' => 'SELECT COUNT(*) FROM barang WHERE stok BETWEEN 1 AND 5',
        ],
        [
            'label' => 'Stok habis',
            'sql' => 'SELECT COUNT(*) FROM barang WHERE stok = 0',
        ],
    ];
    ?>

    <?php foreach ($summaries as $index => $summary): ?>
        <article class="panel stat-card">
            <div class="stat-top">
                <small><?= e($summary['label']) ?></small>
                <span class="stat-mark"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
            </div>
            <strong><?= e(q($summary['sql'])->fetchColumn()) ?></strong>
            <p class="stat-caption">Aset laboratorium komputer</p>
        </article>
    <?php endforeach; ?>
</section>

<section class="panel quick-panel">
    <h2>Akses cepat</h2>
    <p>
        Pilih tindakan untuk mengelola aset laboratorium komputer.
    </p>
    <div class="quick-actions">
        <a class="quick-action" href="barang.php">
            <span class="quick-kicker">01 / DATA</span>
            <strong>Kelola barang</strong>
            <span>Tambah, ubah, cari, dan periksa aset laboratorium.</span>
            <span class="quick-link">Buka halaman <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="quick-action" href="kategori.php">
            <span class="quick-kicker">02 / KATEGORI</span>
            <strong>Atur kategori</strong>
            <span>Kelompokkan komputer, periferal, jaringan, dan lainnya.</span>
            <span class="quick-link">Buka halaman <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="quick-action" href="mutasi.php">
            <span class="quick-kicker">03 / PERGERAKAN</span>
            <strong>Catat mutasi</strong>
            <span>Catat stok masuk dan keluar setiap aset.</span>
            <span class="quick-link">Buka halaman <span aria-hidden="true">&rarr;</span></span>
        </a>
    </div>
</section>

<?php
$recentMutations = q(
    'SELECT m.waktu, m.jenis, m.jumlah, b.kode_barang, b.nama
     FROM mutasi m
     JOIN barang b ON m.barang_id = b.id
     ORDER BY m.id DESC
     LIMIT 5'
)->fetchAll();
?>

<section class="panel">
    <h2>Mutasi stok terbaru</h2>
    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kode barang</th>
                    <th>Nama aset</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$recentMutations): ?>
                    <tr>
                        <td colspan="5">Belum ada riwayat mutasi stok.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($recentMutations as $mutation): ?>
                    <tr>
                        <td><?= e($mutation['waktu']) ?></td>
                        <td><strong><?= e($mutation['kode_barang']) ?></strong></td>
                        <td><?= e($mutation['nama']) ?></td>
                        <td>
                            <span class="pill <?= $mutation['jenis'] === 'masuk' ? 'pill-positive' : 'pill-negative' ?>">
                                <?= e($mutation['jenis']) ?>
                            </span>
                        </td>
                        <td><?= e($mutation['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php endpage(); ?>
