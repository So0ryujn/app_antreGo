<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nomor = $_POST['nomor'];
    $jenis = $_POST['jenis'];

    mysqli_query($koneksi, "INSERT INTO antrian (nomor_antrian, jenis) 
                            VALUES ('$nomor','$jenis')");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Tambah Antrian</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Nomor Antrian</label>
            <input type="text" name="nomor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jenis</label>
            <select name="jenis" class="form-control">
                <option value="umum">Umum</option>
                <option value="prioritas">Prioritas</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="admin.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>