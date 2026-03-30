<?php
// koneksi database
$conn = mysqli_connect("localhost", "root", "", "app_antrean");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil data form
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = $_POST['password'];

// enkripsi password
$password_hash = md5($password);

// simpan ke tabel user
// id_antri seharusnya dikelola oleh AUTO_INCREMENT di database, jadi jangan sertakan kolom
$sql = "INSERT INTO user (email, nama, password)
        VALUES ('$email', '$nama', '$password_hash')";

$query = mysqli_query($conn, $sql);

if ($query) {
    // sukses; arahkan kembali ke halaman login dengan pemberitahuan
    header("Location: login.php?register=sukses");
    exit;
} else {
    // tampilkan pesan kesalahan untuk debugging, tapi jangan expose ke pengunjung
    error_log("Register gagal: " . mysqli_error($conn));
    echo "Terjadi kesalahan pada pendaftaran. Silakan coba lagi nanti.";
}
?>