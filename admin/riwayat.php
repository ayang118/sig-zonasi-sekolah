<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
}

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM pengecekan
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pengecekan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<a href="hapus-riwayat.php"
class="btn"
onclick="return confirm('Hapus seluruh riwayat?')">

Hapus Semua Riwayat

</a>

<br><br>
<body>

<div class="sidebar">

    <h2>SIG SEKOLAH</h2>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="sekolah.php">🏫 Data Sekolah</a>

    <a href="riwayat.php">📋 Riwayat Zonasi</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

    <div class="header">
        <h1>Riwayat Pencarian Sekolah</h1>
        <p>Data hasil pencarian sekolah terdekat oleh siswa</p>
    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Alamat Rumah</th>
            <th>Sekolah Terdekat</th>
            <th>Jarak</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>

        <?php
        $no = 1;

        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_siswa']; ?></td>

            <td><?= $row['alamat']; ?></td>

            <td><?= $row['sekolah_terdekat']; ?></td>

            <td><?= round($row['jarak'],2); ?> KM</td>

            <td>

                <?php
                if($row['status_zonasi'] == 'MASUK ZONASI'){
                    echo "<span style='color:green;font-weight:bold;'>✓ Masuk Zonasi</span>";
                }else{
                    echo "<span style='color:red;font-weight:bold;'>✗ Di Luar Zonasi</span>";
                }
                ?>

            </td>

            <td><?= $row['tanggal']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>