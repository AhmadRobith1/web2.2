<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>From Registrasi</title>
</head>
<body>
    <form action="registrasi.php" method="post">
    <h2>Input Data Registrasi</h2>
    <label for="">Nama</label><br>
    <input type="text" name="username"><br>
    <label for="">Email</label><br>
    <input type="email" name="email"><br>
    <label for="">Jenis Kelamin</label><br>
    <select name="jenisKelamin" id="">
        <option value="Laki-Laki">Laki-Laki</option>
        <option value="Perempuan">Perempuan</option>
    </select><br>
    <label for="">Alamat</label><br>
    <textarea name="alamat" id=""></textarea><br>
    <button type="submit">Simpan</button>
    <button type="reset">Batal</button>
    </form>
</body>
</html>