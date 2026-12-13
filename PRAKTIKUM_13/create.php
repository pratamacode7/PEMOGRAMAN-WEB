<?php
require_once "koneksi.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = 
            'INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (:nim, :nama, :jurusan)';
    $mahasiswa = $pdo->prepare($sql);
    $mahasiswa->execute(['nim' => $nim, 'nama' => $nama, 'jurusan' => $jurusan]);
    
    
    header("Location: index.php");
    exit;


}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>

    <form action="create.php" method="post">
        <label for="nim">Nim</label>
        <input type="number" id="nim" name="nim" required>

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" required>

        <label for="jurusan">Jurusan</label>
        <input type="text" id="jurusan" name="jurusan" required>
 
        <button type="submit">Simpan</button>
        <a href="index.php">Kembali</a>

    </form>
</body>
</html>