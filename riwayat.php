<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "
SELECT * FROM riwayat 
WHERE id_user='$id_user'
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #f2f5f9;
        }

        .header {
            background: linear-gradient(90deg, #e51ec7, #f542f2);
            color: white;
            text-align: center;
            padding: 18px;
            font-weight: 700;
            font-size: 20px;
        }

        .container {
            width: 95%;
            max-width: 420px;
            margin: 20px auto;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .card h3 {
            color: #e65771;
            margin-bottom: 5px;
        }

        .tanggal {
            font-size: 13px;
            color: #777;
            margin-bottom: 10px;
        }

        .item {
            margin-bottom: 10px;
        }

        .item b {
            color: #333;
        }

        .empty {
            text-align: center;
            color: #999;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <div class="header">
        Riwayat Pemeriksaan
    </div>

    <div class="container">

        <?php if (mysqli_num_rows($query) > 0) { ?>

            <?php while ($d = mysqli_fetch_assoc($query)) { ?>
                <div class="card">
                    
                    <h3>Riwayat Pemeriksaan</h3>
                    <div class="tanggal"><?= $d['tanggal']; ?></div>

                    <div class="item">
                        <b>Diagnosa:</b><br>
                        <?= $d['diagnosa']; ?>
                    </div>

                    <div class="item">
                        <b>Keluhan:</b><br>
                        <?= $d['keluhan']; ?>
                    </div>

                    <div class="item">
                        <b>Terapi:</b><br>
                        <?= $d['terapi']; ?>
                    </div>

                </div>
            <?php } ?>

        <?php } else { ?>

            <div class="empty">
                Belum ada riwayat pemeriksaan 
            </div>

        <?php } ?>

    </div>

</body>
</html>