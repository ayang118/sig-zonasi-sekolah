<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Pencarian Sekolah Terdekat</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<style>
#map{
    height:500px;
    width:100%;
    border-radius:10px;
    margin-top:15px;
}

.form-box{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.form-box h3{
    margin-bottom:15px;
    color:#1f4e79;
}

.form-box p{
    margin-bottom:15px;
    color:#555;
    line-height:1.6;
}

#infoLokasi{
    margin-top:10px;
    padding:12px;
    background:#f4f6f9;
    border-radius:8px;
    color:#555;
}

input, textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
}

.btn-lokasi{
    background:#28a745;
    margin-bottom:10px;
}

.btn-lokasi:hover{
    background:#218838;
}

button{
    background:#1f4e79;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#163958;
}
</style>
</head>
<body>

<div class="topbar">
    <h2>Pencarian Sekolah Terdekat Bogor Tengah</h2>
</div>

<div class="user-content">

<div class="form-box">

<h3>Informasi Siswa</h3>

<p>
Isi data berikut. Anda bisa memilih lokasi rumah dengan 3 cara:
<br>• Ketik alamat rumah
<br>• Gunakan lokasi saat ini
<br>• Klik langsung pada peta
</p>

<form action="hasil.php" method="POST">

<label>Nama Siswa</label>
<input type="text"
name="nama"
placeholder="Masukkan nama siswa"
required>

<br><br>

<label>Alamat Rumah</label>
<textarea
name="alamat"
id="alamat"
placeholder="Alamat akan terisi otomatis jika lokasi dipilih"
required></textarea>

<br><br>

<input type="hidden" id="latitude" name="latitude" required>
<input type="hidden" id="longitude" name="longitude" required>

<button type="button" class="btn-lokasi" onclick="getLocation()">
📍 Gunakan Lokasi Saya
</button>

<br><br>

<label>Status Lokasi</label>
<div id="infoLokasi">
📍 Belum ada lokasi yang dipilih
</div>

<br>

<button type="submit">
Cari Sekolah Terdekat
</button>

</form>

</div>

<div class="card">

<h3>Peta Lokasi</h3>

<p>Klik peta untuk memilih lokasi rumah secara manual.</p>

<div id="map"></div>

</div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
var map = L.map('map').setView([-6.5945,106.7995],14);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}
).addTo(map);

var marker;

async function getAddress(lat,lng){

    try{
        let response = await fetch(
            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`
        );

        let data = await response.json();

        if(data.display_name){
            document.getElementById("alamat").value =
            data.display_name;

            document.getElementById("infoLokasi").innerHTML =
            "✅ Lokasi berhasil dipilih<br>" + data.display_name;
        }else{
            document.getElementById("infoLokasi").innerHTML =
            "✅ Lokasi berhasil dipilih";
        }

    }catch(error){
        document.getElementById("infoLokasi").innerHTML =
        "✅ Lokasi berhasil dipilih";
    }
}

function setMarker(lat,lng,text){

    if(marker){
        map.removeLayer(marker);
    }

    marker = L.marker([lat,lng])
        .addTo(map)
        .bindPopup(text)
        .openPopup();

    map.setView([lat,lng],16);

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    getAddress(lat,lng);
}

map.on('click', function(e){
    setMarker(
        e.latlng.lat,
        e.latlng.lng,
        "Lokasi Rumah"
    );
});

function getLocation(){

    if(navigator.geolocation){

        document.getElementById("infoLokasi").innerHTML =
        "⏳ Sedang mengambil lokasi...";

        navigator.geolocation.getCurrentPosition(
            function(position){

                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                setMarker(lat,lng,"Lokasi Anda");
            },
            function(error){

                let pesan = "Gagal mengambil lokasi.";

                if(error.code===1){
                    pesan = "Izin lokasi ditolak.";
                }
                else if(error.code===2){
                    pesan = "Lokasi tidak tersedia.";
                }
                else if(error.code===3){
                    pesan = "Permintaan lokasi timeout.";
                }

                alert(pesan);

                document.getElementById("infoLokasi").innerHTML =
                "❌ " + pesan;
            }
        );

    }else{
        alert("Browser tidak mendukung GPS.");
    }
}

document.querySelector("form").addEventListener(
"submit",
function(e){

    if(document.getElementById("latitude").value==""){
        alert("Silakan pilih lokasi rumah terlebih dahulu.");
        e.preventDefault();
    }

});
</script>

</body>
</html>