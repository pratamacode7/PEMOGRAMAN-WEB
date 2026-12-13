<?php

require '../config/koneksi.php';
guard();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();

    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $prefix = strtoupper(trim($_POST['prefix'] ?? ''));

    try {
        if (isset($_POST['hapus'])) {
            q('DELETE FROM kategori WHERE id = ?', [$id]);
        } else {
            if (
                $nama === ''
                || strlen($nama) > 100
                || !preg_match('/^[A-Z]{3}$/', $prefix)
            ) {
                throw new Exception(
                    'Nama kategori tidak valid atau prefix harus tepat tiga huruf.'
                );
            }

            if ($id) {
                q(
                    'UPDATE kategori SET nama = ?, prefix = ? WHERE id = ?',
                    [$nama, $prefix, $id]
                );
            } else {
                q(
                    'INSERT INTO kategori(nama, prefix) VALUES (?, ?)',
                    [$nama, $prefix]
                );
            }
        }

        go('kategori.php');
    } catch (PDOException $exception) {
        $error = 'Nama kategori atau prefix sudah digunakan, atau kategori masih digunakan barang.';
    } catch (Exception $exception) {
        $error = $exception->getMessage();
    }
}

$edit = q(
    'SELECT * FROM kategori WHERE id = ?',
    [(int) ($_GET['edit'] ?? 0)]
)->fetch();

layout('Kategori aset');

if ($error) {
    err($error);
}
?>

<section class="panel">
    <h2><?= $edit ? 'Edit' : 'Tambah' ?> kategori</h2>

    <form method="post">
        <?php field(); ?>
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">

        <label>
            Nama kategori
            <input
                name="nama"
                maxlength="100"
                required
                value="<?= e($edit['nama'] ?? '') ?>"
            >
        </label>
        <label>
            Prefix (3 huruf)
            <input
                name="prefix"
                maxlength="3"
                pattern="[A-Za-z]{3}"
                title="Masukkan tepat tiga huruf, misalnya KOM"
                required
                value="<?= e($edit['prefix'] ?? '') ?>"
            >
        </label>
        <button>Simpan</button>
        <a href="kategori.php">Batal</a>
    </form>
</section>

<section class="panel">
    <h2>Daftar kategori</h2>
    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Prefix</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $row): ?>
                    <tr>
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['nama']) ?></td>
                        <td><span class="pill"><?= e($row['prefix']) ?></span></td>
                        <td>
                            <a href="?edit=<?= e($row['id']) ?>">Edit</a>
                            <form class="inline" method="post">
                                <?php field(); ?>
                                <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                <button class="danger" name="hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php endpage(); ?>
