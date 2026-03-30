<?php
$_SERVER = "localhost";
$username = "root";
$password = "";
$database = "app_antrean";

$conn = mysqli_connect($_SERVER, $username, $password, $database);

date_default_timezone_set('Asia/Jakarta');

// if($koneksi) {
//     echo "berhasil";
// } else {
//     echo "gagal";
// }
?>