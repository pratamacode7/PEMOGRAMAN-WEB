<?php

require '../config/koneksi.php';
guard();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();

    $barangId = (int) ($_POST['barang_id'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $jumlah = filter_var(
        $_POST['jumlah'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 1000000]]
    );

    try {
        if (!$jumlah || !in_array($jenis, ['masuk', 'keluar'], true)) {
            throw new Exception('Mutasi tidak valid.');
        }

        $db->beginTransaction();

        $barang = q(
            'SELECT stok FROM barang WHERE id = ? FOR UPDATE',
            [$barangId]
        )->fetch();

        if (!$barang) {
            throw new Exception('Barang tidak ditemukan.');
        }

        $stok = $barang['stok']
            + ($jenis === 'masuk' ? $jumlah : -$jumlah);

        if ($stok < 0) {
            throw new Exception('Stok tidak mencukupi.');
        }

        q(
            'UPDATE barang SET stok = ? WHERE id = ?',
            [$stok, $barangId]
        );
        q(
            'INSERT INTO mutasi(barang_id, jenis, jumlah) VALUES (?, ?, ?)',
            [$barangId, $jenis, $jumlah]
        );

        $db->commit();
        go('mutasi.php');
    } catch (Exception $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $error = $exception instanceof PDOException
            ? 'Mutasi gagal.'
            : $exception->getMessage();
    }
}

layout('Mutasi aset');

if ($error) {
    err($error);
}
?>

<section class="panel">
    <h2>Catat mutasi aset</h2>

    <form method="post">
        <?php field(); ?>

        <div class="formgrid">
            <label>
                Aset
                <select name="barang_id" required>
                    <option value="">Pilih barang</option>
                    <?php foreach (q('SELECT * FROM barang ORDER BY nama') as $row): ?>
                        <option value="<?= e($row['id']) ?>">
                            <?= e($row['kode_barang']) ?> — <?= e($row['nama']) ?>
                            (<?= e($row['stok']) ?> unit)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Jenis
                <select name="jenis">
                    <option value="masuk">Masuk</option>
                    <option value="keluar">Keluar</option>
                </select>
            </label>

            <label>
                Jumlah
                <input type="number" name="jumlah" min="1" max="1000000" required>
            </label>
        </div>

        <button>Catat mutasi</button>
    </form>
</section>

<section class="panel">
    <h2>Riwayat</h2>
    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kode</th>
                    <th>Aset</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $riwayat = q(
                    'SELECT m.*, b.kode_barang, b.nama
                     FROM mutasi m
                     JOIN barang b ON m.barang_id = b.id
                     ORDER BY m.id DESC'
                );
                ?>

                <?php foreach ($riwayat as $row): ?>
                    <tr>
                        <td><?= e($row['waktu']) ?></td>
                        <td><strong><?= e($row['kode_barang']) ?></strong></td>
                        <td><?= e($row['nama']) ?></td>
                        <td>
                            <span class="pill <?= $row['jenis'] === 'masuk' ? 'pill-positive' : 'pill-negative' ?>">
                                <?= e($row['jenis']) ?>
                            </span>
                        </td>
                        <td><?= e($row['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php endpage(); ?>
