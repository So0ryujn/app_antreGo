<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE email = '$email' AND password = md5('$password')";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)==1){
    $user = mysqli_fetch_assoc($query);
    $_SESSION['id_user'] = $user['id_user'];
    header("location:index.php?login=sukses");
}else{
     header("location:index.php?login=sukses");
}
?>
