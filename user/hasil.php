<?php

include "../config/koneksi.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

$lat1 = $_POST['latitude'];
$lon1 = $_POST['longitude'];

function haversine(
    $lat1,
    $lon1,
    $lat2,
    $lon2
){

$earth = 6371;

$dLat = deg2rad($lat2 - $lat1);
$dLon = deg2rad($lon2 - $lon1);

$a =
sin($dLat/2) * sin($dLat/2)
+
cos(deg2rad($lat1))
*
cos(deg2rad($lat2))
*
sin($dLon/2)
*
sin($dLon/2);

$c =
2 *
atan2(
sqrt($a),
sqrt(1-$a)
);

return $earth * $c;

}

$sekolahTerdekat = null;

$jarakTerdekat = 999999;

$data = mysqli_query(
$koneksi,
"SELECT * FROM sekolah"
);

while($row=mysqli_fetch_assoc($data)){

    $jarak = haversine(
        $lat1,
        $lon1,
        $row['latitude'],
        $row['longitude']
    );

    if($jarak < $jarakTerdekat){

        $jarakTerdekat = $jarak;

        $sekolahTerdekat = $row;
    }
}

$status = "DI LUAR ZONASI";

if(
$jarakTerdekat
<=
$sekolahTerdekat['radius_zonasi']
){
    $status = "MASUK ZONASI";
}

mysqli_query($koneksi,"
INSERT INTO pengecekan
(
nama_siswa,
alamat,
latitude,
longitude,
sekolah_terdekat,
jarak,
radius_zonasi,
status_zonasi
)
VALUES
(
'$nama',
'$alamat',
'$lat1',
'$lon1',
'".$sekolahTerdekat['nama_sekolah']."',
'$jarakTerdekat',
'".$sekolahTerdekat['radius_zonasi']."',
'$status'
)
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Hasil Zonasi</title>
<link rel="stylesheet"
href="../assets/css/style.css">
</head>
<body>

<div class="user-content">

<div class="card">

<h1>Hasil Analisis Zonasi</h1>

<hr><br>

<p>
<b>Nama Siswa :</b>
<?= $nama; ?>
</p>

<br>

<p>
<b>Sekolah Terdekat :</b>
<?= $sekolahTerdekat['nama_sekolah']; ?>
</p>

<br>

<p>
<b>Alamat Sekolah :</b>
<?= $sekolahTerdekat['alamat']; ?>
</p>

<br>

<p>
<b>Jarak :</b>
<?= round($jarakTerdekat,2); ?>
 KM
</p>

<br>

<p>
<b>Radius Zonasi :</b>
<?= $sekolahTerdekat['radius_zonasi']; ?>
 KM
</p>

<br>

<h2>

<?php

if($status=="MASUK ZONASI"){

    echo "
    <span style='color:green'>
    ✓ MASUK ZONASI
    </span>
    ";

}else{

    echo "
    <span style='color:red'>
    ✗ DI LUAR ZONASI
    </span>
    ";

}

?>

</h2>

<br>

<a href="cek-zonasi.php"
class="btn">

Kembali

</a>

</div>

</div>

</body>
</html>