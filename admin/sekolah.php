<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
}

$sekolah = mysqli_query($koneksi,"SELECT * FROM sekolah");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sekolah</title>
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
        <h1>Data Sekolah</h1>
        <p>Kelola data sekolah Kecamatan Bogor Tengah</p>
    </div>

    <a href="tambah-sekolah.php" class="btn">
        + Tambah Sekolah
    </a>

    <table>

        <tr>
            <th>No</th>
            <th>Nama Sekolah</th>
            <th>Alamat</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Radius</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;
        while($row=mysqli_fetch_assoc($sekolah)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_sekolah']; ?></td>

            <td><?= $row['alamat']; ?></td>

            <td><?= $row['latitude']; ?></td>

            <td><?= $row['longitude']; ?></td>

            <td><?= $row['radius_zonasi']; ?> KM</td>

            <td>

                <a href="edit-sekolah.php?id=<?= $row['id']; ?>" class="edit">
                    Edit
                </a>

                <a href="hapus-sekolah.php?id=<?= $row['id']; ?>"
                class="hapus"
                onclick="return confirm('Yakin ingin menghapus data?')">
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>