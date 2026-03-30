<?php
include '../koneksi.php';

$umum = mysqli_query($conn, "SELECT * FROM tbl_antrian WHERE jenis='umum' AND status='menunggu' ORDER BY id ASC");
$prioritas = mysqli_query($conn, "SELECT * FROM tbl_antrian WHERE jenis='prioritas' AND status='menunggu' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="text-center mb-4">HALAMAN ADMIN ANTRIAN</h3>

    <div class="row">

        <!-- UMUM -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    Nomor Antrian UMUM
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Nomor</th>
                            <th>Panggil</th>
                        </tr>

                        <?php while($row = mysqli_fetch_assoc($umum)) { ?>
                        <tr>
                            <td><?= $row['nomor_antrian']; ?></td>
                            <td>
                                <a href="panggil.php?id=<?= $row['id']; ?>" 
                                   class="btn btn-success btn-sm">
                                   Panggil
                                </a>
                            </td>
                        </tr>
                        <?php } ?>

                    </table>
                </div>
            </div>
        </div>

        <!-- PRIORITAS -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    Nomor Antrian PRIORITAS
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Nomor</th>
                            <th>Panggil</th>
                        </tr>

                        <?php while($row = mysqli_fetch_assoc($prioritas)) { ?>
                        <tr>
                            <td><?= $row['nomor_antrian']; ?></td>
                            <td>
                                <a href="panggil.php?id=<?= $row['id']; ?>" 
                                   class="btn btn-success btn-sm">
                                   Panggil
                                </a>
                            </td>
                        </tr>
                        <?php } ?>

                    </table>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-4 text-center">
        <a href="tambah.php" class="btn btn-primary">Tambah Antrian</a>
    </div>

</div>

</body>
</html>