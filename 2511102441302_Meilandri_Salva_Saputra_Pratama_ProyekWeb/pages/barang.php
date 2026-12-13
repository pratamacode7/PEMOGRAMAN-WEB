<?php

require '../config/koneksi.php';
guard();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();

    $id = (int) ($_POST['id'] ?? 0);
    $old = q(
        'SELECT * FROM barang WHERE id = ?',
        [$id]
    )->fetch();
    $newPhoto = null;

    try {
        if (isset($_POST['hapus'])) {
            q('DELETE FROM barang WHERE id = ?', [$id]);

            if (!empty($old['foto'])) {
                @unlink('../assets/uploads/' . $old['foto']);
            }
        } else {
            $nama = trim($_POST['nama'] ?? '');
            $kategoriId = (int) ($_POST['kategori_id'] ?? 0);

            if (!$nama || strlen($nama) > 100 || !$kategoriId) {
                throw new Exception('Data barang tidak valid.');
            }

            $foto = $old['foto'] ?? null;
            $upload = $_FILES['foto'] ?? null;

            if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
                $allowedTypes = [
                    'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp',
                ];
                $extension = strtolower(
                    pathinfo($upload['name'], PATHINFO_EXTENSION)
                );

                if (
                    $upload['error'] !== UPLOAD_ERR_OK
                    || $upload['size'] > 2097152
                    || !isset($allowedTypes[$extension])
                    || mime_content_type($upload['tmp_name']) !== $allowedTypes[$extension]
                    || !getimagesize($upload['tmp_name'])
                ) {
                    throw new Exception(
                        'Foto harus JPG, PNG atau WEBP maksimal 2 MB.'
                    );
                }

                $newPhoto = bin2hex(random_bytes(16)) . '.' . $extension;

                if (!move_uploaded_file(
                    $upload['tmp_name'],
                    '../assets/uploads/' . $newPhoto
                )) {
                    throw new Exception('Upload gagal.');
                }

                $foto = $newPhoto;
            }

            if ($id) {
                q(
                    'UPDATE barang SET nama = ?, kategori_id = ?, foto = ? WHERE id = ?',
                    [$nama, $kategoriId, $foto, $id]
                );
            } else {
                $db->beginTransaction();
                $kodeBarang = nextItemCode($kategoriId);
                q(
                    'INSERT INTO barang(kode_barang, nama, kategori_id, foto) VALUES (?, ?, ?, ?)',
                    [$kodeBarang, $nama, $kategoriId, $foto]
                );
                $db->commit();
            }

            if ($newPhoto && !empty($old['foto'])) {
                @unlink('../assets/uploads/' . $old['foto']);
            }
        }

        go('barang.php');
    } catch (Exception $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        if ($newPhoto) {
            @unlink('../assets/uploads/' . $newPhoto);
        }

        $error = $exception instanceof PDOException
            ? 'Gagal menyimpan data barang.'
            : $exception->getMessage();
    }
}

$edit = q(
    'SELECT * FROM barang WHERE id = ?',
    [(int) ($_GET['edit'] ?? 0)]
)->fetch();
$categories = q('SELECT * FROM kategori ORDER BY nama')->fetchAll();
$search = trim($_GET['q'] ?? '');
$categoryFilter = (int) ($_GET['kategori'] ?? 0);

$sql = 'SELECT b.*, k.nama AS kategori
        FROM barang b
        JOIN kategori k ON b.kategori_id = k.id
        WHERE (b.nama LIKE ? OR b.kode_barang LIKE ?)';
$searchTerm = '%' . $search . '%';
$arguments = [$searchTerm, $searchTerm];

if ($categoryFilter) {
    $sql .= ' AND b.kategori_id = ?';
    $arguments[] = $categoryFilter;
}

$rows = q($sql . ' ORDER BY b.id DESC', $arguments);

layout('Data aset laboratorium');

if ($error) {
    err($error);
}
?>

<section class="panel">
    <h2><?= $edit ? 'Edit' : 'Tambah' ?> aset</h2>

    <form method="post" enctype="multipart/form-data">
        <?php field(); ?>
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">

        <p class="form-help">
            <?php if ($edit): ?>
                Kode barang
                <strong><?= e($edit['kode_barang']) ?></strong>
                tidak berubah saat data barang diedit.
            <?php else: ?>
                Kode barang akan dibuat otomatis berdasarkan prefix kategori.
            <?php endif; ?>
        </p>

        <div class="formgrid">
            <label>
                Nama aset
                <input
                    name="nama"
                    required
                    maxlength="100"
                    value="<?= e($edit['nama'] ?? '') ?>"
                >
            </label>

            <label>
                Kategori
                <select name="kategori_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= e($category['id']) ?>"
                            <?= ($edit['kategori_id'] ?? 0) == $category['id'] ? 'selected' : '' ?>
                        >
                            <?= e($category['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Foto (maks. 2 MB)
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            </label>
        </div>

        <button>Simpan</button>
        <a href="barang.php">Batal</a>
    </form>
</section>

<section class="panel">
    <h2>Daftar barang</h2>

    <form method="get" class="filters">
        <input
            name="q"
            placeholder="Cari kode atau nama aset"
            value="<?= e($search) ?>"
        >
        <select name="kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= e($category['id']) ?>"
                    <?= $categoryFilter == $category['id'] ? 'selected' : '' ?>
                >
                    <?= e($category['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button>Cari</button>
    </form>

    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Foto</th>
                    <th>Aset</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php
                    $stock = (int) $row['stok'];
                    $status = $stock > 5
                        ? 'Tersedia'
                        : ($stock > 0 ? 'Menipis' : 'Habis');
                    $statusClass = $stock > 5
                        ? 'pill-positive'
                        : ($stock === 0 ? 'pill-negative' : '');
                    ?>
                    <tr>
                        <td><strong><?= e($row['kode_barang']) ?></strong></td>
                        <td>
                            <?php if ($row['foto']): ?>
                                <img
                                    class="thumb"
                                    src="../assets/uploads/<?= e($row['foto']) ?>"
                                    alt="Foto barang"
                                >
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td><?= e($row['nama']) ?></td>
                        <td><?= e($row['kategori']) ?></td>
                        <td><?= e($row['stok']) ?></td>
                        <td>
                            <span class="pill <?= $statusClass ?>">
                                <?= e($status) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?= e($row['id']) ?>">Edit</a>
                            <form
                                class="inline"
                                method="post"
                                onsubmit="return confirm('Hapus barang beserta riwayat mutasinya?')"
                            >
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
