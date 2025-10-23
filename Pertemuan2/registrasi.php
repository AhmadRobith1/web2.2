<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $kembali = "<a href='formRegistrasi.php'>Kembali<a/>";
    if ($_POST['username'] == ""||$_POST['email'] == ""||$_POST['alamat'] == ""){
        if($_POST['username'] == ""){
            echo "Maaf... nama tidak boleh kosong"."<br>";
        }
        if($_POST['email'] == ""){
            echo "Maaf... email tidak boleh kosong"."<br>";
        }
        if($_POST['alamat'] == ""){
            echo "Maaf... alamat tidak boleh kosong"."<br>".$kembali;
        }
    }else{
        echo '<h2>Registrasi Berhasil</h2>';
        echo "nama = ".$_POST['username'].'<br>';
        echo $_POST['email'].'<br>';
        echo $_POST['jenisKelamin'].'<br>';
        echo $_POST['alamat'].'<br>';

    echo'<button><a href="formRegistrasi.php">kembali</a></button>';
    }
    ?>
    
</body>
</html>