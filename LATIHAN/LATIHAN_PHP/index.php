<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

//perintah dasar
echo "Hello, World!<br>";

// DEKLARASI VARIABEL
$nama = "Pratama";
$umur = 19;

echo "$nama <br>";
echo "$umur <br>";


// OPERATOR
$x = 10;
$y = 5;

$hasil = $x + $y;
echo "$hasil <br>";


//PERCABANGAN
if($x > $y){
    echo "$x lebih besar dari $y <br>";
} else {
    echo "$x tidak lebih besar dari $y <br>";
}   


//PERULANGAN
for($i = 0; $i < 5; $i++){
    echo "nilai $i <br>";
}

// FUNCTION WITH PARAMETER
function tampilNama($nama){
    echo "nama : $nama <br>";
}

tampilNama("Pratama");//ARGUMENT


// FUNCTION WITH RETURN VALUE
function nilai($x, $y){
    return $x + $y;
}
echo nilai(10, 5);
?>

<p><?php echo $nama; ?></p>
<p><?php echo $umur; ?></p>




</body>
</html>