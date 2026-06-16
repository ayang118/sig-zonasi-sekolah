<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>SIG Zonasi Sekolah Bogor Tengah</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<link rel="stylesheet"
href="../assets/css/style.css"/>

<style>

#map{
    height:600px;
    width:100%;
    border-radius:10px;
}

</style>

</head>
<body>

<div class="topbar">

    <h2>
        Sistem Informasi Geografis Persebaran Sekolah
    </h2>

</div>

<div class="user-content">

    <div class="card">

        <h3>Peta Persebaran Sekolah</h3>

        <p>
            Klik marker sekolah untuk melihat informasi sekolah.
        </p>

        <br>

        <div style="margin-bottom:20px;">

            <a href="cek-zonasi.php" class="btn">
                Cek Zonasi Sekolah
            </a>

        </div>

        <div id="map"></div>

    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView(
[-6.5945,106.7995],
14
);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}
).addTo(map);

</script>

<script src="get-sekolah.php"></script>

</body>
</html>