<?php

include "../config/koneksi.php";

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM sekolah"
);

while($row=mysqli_fetch_assoc($data)){

?>

L.marker([
<?= $row['latitude']; ?>,
<?= $row['longitude']; ?>
])

.addTo(map)

.bindPopup(

`
<b><?= $row['nama_sekolah']; ?></b>

<br><br>

<?= $row['alamat']; ?>

<br><br>

Radius Zonasi :
<?= $row['radius_zonasi']; ?> KM

`

);

<?php } ?>