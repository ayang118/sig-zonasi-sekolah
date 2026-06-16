<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
}

$totalSekolah = mysqli_num_rows(
    mysqli_query($koneksi,"SELECT * FROM sekolah")
);

$totalPengecekan = mysqli_num_rows(
    mysqli_query($koneksi,"SELECT * FROM pengecekan")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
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
        <h1>Dashboard Admin</h1>
        <p>Selamat Datang, <?php echo $_SESSION['nama']; ?></p>
    </div>

    <div class="cards">

        <div class="card">
            <h2><?php echo $totalSekolah; ?></h2>
            <p>Total Sekolah</p>
        </div>

        <div class="card">
            <h2><?php echo $totalPengecekan; ?></h2>
            <p>Total Pengecekan</p>
        </div>

    </div>

    <div class="card besar">

        <h3>
            Sistem Informasi Geografis Pemetaan Persebaran Sekolah
        </h3>

        <p>
            Sistem ini digunakan untuk memetakan lokasi sekolah
            di Kecamatan Bogor Tengah serta menganalisis
            zonasi sekolah terdekat dari rumah siswa.
        </p>

    </div>

</div>

</body>
</html>