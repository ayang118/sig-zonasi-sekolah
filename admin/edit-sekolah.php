<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT * FROM sekolah WHERE id='$id'"
    )
);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    $radius = $_POST['radius'];

    mysqli_query($koneksi,"
        UPDATE sekolah
        SET
        nama_sekolah='$nama',
        alamat='$alamat',
        latitude='$lat',
        longitude='$lng',
        radius_zonasi='$radius'
        WHERE id='$id'
    ");

    header("Location: sekolah.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Sekolah</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="content">

<h1>Edit Sekolah</h1>

<form method="POST">

<label>Nama Sekolah</label>
<input type="text"
name="nama"
value="<?= $data['nama_sekolah']; ?>">

<br><br>

<label>Alamat</label>
<textarea name="alamat"><?= $data['alamat']; ?></textarea>

<br><br>

<label>Latitude</label>
<input type="text"
name="latitude"
value="<?= $data['latitude']; ?>">

<br><br>

<label>Longitude</label>
<input type="text"
name="longitude"
value="<?= $data['longitude']; ?>">

<br><br>

<label>Radius Zonasi</label>
<input type="number"
name="radius"
value="<?= $data['radius_zonasi']; ?>">

<br><br>

<button name="update">
    Update Data
</button>

<a href="sekolah.php" class="btn">
    Kembali
</a>

</form>

</div>

</body>
</html>