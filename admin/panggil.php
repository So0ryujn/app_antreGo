<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE antrian SET status='dipanggil' WHERE id='$id'");

header("Location: admin.php");
exit;
?>