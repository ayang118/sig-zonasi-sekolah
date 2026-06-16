<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    $radius = $_POST['radius'];

    mysqli_query($koneksi,"
        INSERT INTO sekolah
        (
            nama_sekolah,
            alamat,
            latitude,
            longitude,
            radius_zonasi
        )
        VALUES
        (
            '$nama',
            '$alamat',
            '$lat',
            '$lng',
            '$radius'
        )
    ");

    header("Location: sekolah.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Sekolah</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="content">

<h1>Tambah Sekolah</h1>

<form method="POST">

<label>Nama Sekolah</label>
<input type="text" name="nama" required>

<br><br>

<label>Alamat</label>
<textarea name="alamat" required></textarea>

<br><br>

<label>Latitude</label>
<input type="text" name="latitude" required>

<br><br>

<label>Longitude</label>
<input type="text" name="longitude" required>

<br><br>

<label>Radius Zonasi (KM)</label>
<input type="number" name="radius" value="3">

<br><br>

<button name="simpan">
    Simpan Data
</button>

<a href="sekolah.php" class="btn">
    Kembali
</a>

</form>

</div>

</body>
</html>