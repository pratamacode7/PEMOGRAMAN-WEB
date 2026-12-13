<?php
require_once "koneksi.php";
//Mengambil data dari tabel mahasiswa
$mahasiswa = $pdo->query("SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <a href="create.php"class="btn-tambah">+ Tambah Mahasiswa</a>



    <table>
        <thead>

                <th>No</th>
                <th>Nim</th>
                <th>Nama</th>
                <th>Jurusan</th>
        </thead>
        <tbody>
            <?php $no = 1; 
            foreach($mahasiswa as $mhs) : ?>
            <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($mhs['nim'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($mhs['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($mhs['jurusan'], ENT_QUOTES, 'UTF-8') ?></td>

            <td>
                <a href="edit.php?id=<?= urlencode($mhs['id']) ?>" class="btn-edit">Edit</a>
                <a href="delete.php?id=<?= urlencode($mhs['id']) ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>

        <?php endforeach; ?>   
        
        
     </tbody>
</body>
</html>

