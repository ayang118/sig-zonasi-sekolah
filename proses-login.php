<?php
session_start();
include "config/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM admin
     WHERE username='$username'
     AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['login'] = true;
    $_SESSION['nama'] = $data['nama_admin'];

    header("Location: admin/dashboard.php");

}else{

    echo "
    <script>
        alert('Username atau Password Salah');
        window.location='login.php';
    </script>
    ";

}
?>