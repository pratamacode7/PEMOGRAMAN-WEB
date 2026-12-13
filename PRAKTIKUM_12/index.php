<?php

// variabel scope
$x = 10;

function tampilX() {
    global $x;
    return $x;
}

// variabel superglobal => array associative

// $_GET['nama'] = "Pratama";

// var_dump($x);
// var_dump($_GET);
// var_dump($_POST);
// var_dump($_SERVER);
// var_dump($_REQUEST);

// Membuat data
$mahasiswa = [
    [
        "id" => 1,
        "nama" => "Meilandri Salva",
        "nim" => "2511102441314",
        "nilai" => "100"
    ],
    [
        "id" => 2,
        "nama" => "Saputra Pratama",
        "nim" => "2511102441302",
        "nilai" => "90"
    ],
]; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Selamat Datang, <?= htmlspecialchars($_POST['nama'] ?? 'Mahasiswa', ENT_QUOTES, 'UTF-8') ?></h1>
    <h1>Data Mahasiswa</h1>
    <table>
        <thead>
            <th>No</th>
            <th>Nama</th>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?php echo $mhs['id']; ?></td>
                    <td><a href="mahasiswa.php?nama=<?php echo $mhs['nama']; ?>
                    &nim=<?php echo $mhs['nim']; ?>
                    &nilai=<?php echo $mhs['nilai']; ?>"><?php echo $mhs['nama']; ?></a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>