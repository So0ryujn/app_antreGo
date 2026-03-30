<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];
$tanggal = date("Y-m-d");
$id_category = 2;

$query = mysqli_query($conn, "SELECT * FROM antrian 
WHERE id_user='$id_user' AND tanggal='$tanggal' AND id_category='$id_category'");

$data = mysqli_fetch_assoc($query);

$no_antrian = $data['no_antrian'] ?? "-";
$status = $data['status'] ?? "belum check-in";
$id_antri = $data['id_antri'] ?? 0;


// CHECK IN
if (isset($_POST['checkin'])) {
    mysqli_query($conn, "UPDATE antrian 
    SET status='sudah check-in'
    WHERE id_antri='$id_antri'");

    header("Location: struck_prioritas.php");
    exit;
}


// BATALKAN
if (isset($_POST['batal'])) {
    mysqli_query($conn, "UPDATE antrian 
    SET status='dibatalkan'
    WHERE id_antri='$id_antri'");

    header("Location: struck_prioritas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomor Antrean Prioritas</title>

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
            background: linear-gradient(90deg, #1e88e5, #42a5f5);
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
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .unit {
            border: 2px solid #eee;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 15px;
        }

        .unit h3 {
            font-size: 20px;
        }

        .queue-box {
            background: #fff3cd;
            border: 2px solid #ffe082;
            border-radius: 18px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .queue-box h4 {
            color: #f57f17;
            margin-bottom: 10px;
        }

        .queue-number {
            font-size: 60px;
            font-weight: 800;
            color: #f57f17;
        }

        .info {
            display: flex;
            justify-content: space-between;
            text-align: center;
            margin: 20px 0;
        }

        .info div {
            flex: 1;
        }

        .status {
            margin-top: 15px;
        }

        .status h3 {
            margin-bottom: 10px;
        }

        .status-item {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .circle {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #f57f17;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #f57f17;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
        }

        .btn:hover {
            background: #e65100;
        }

        .btn-disabled {
            background: #999;
            cursor: not-allowed;
        }
    </style>
</head>

<body>

    <div class="header">
        Antrian AntreGo
    </div>

    <div class="container">
        <div class="card">

            <h2 style="text-align:center;margin-bottom:15px;">ANTRIAN PRIORITAS</h2>

            <div class="unit">
                <h3>Antrian Prioritas</h3>
            </div>

            <div class="queue-box">
                <h4>Nomor Antrean</h4>
                <div class="queue-number"><?php echo $no_antrian; ?></div>
            </div>

            <div class="info">
                <div>
                    <strong>Sisa</strong><br>0
                </div>
                <div>
                    <strong>Estimasi</strong><br>Hari Ini
                </div>
                <div>
                    <strong>Dilayani</strong><br>-
                </div>
            </div>

            <div class="status">

                <h3>Status Antrean</h3>

                <div class="status-item">
                    <div class="circle">✓</div>
                    <div>Berhasil Ambil Antrean</div>
                </div>

                <div class="status-item">
                    <div class="circle">✓</div>
                    <div>
                        <?php
                        if ($status == "belum check-in") {
                            echo "Menunggu Check In";
                        } elseif ($status == "sudah check-in") {
                            echo "Sudah Check In";
                        } elseif ($status == "dibatalkan") {
                            echo "Antrian Dibatalkan";
                        }
                        ?>
                    </div>
                </div>

            </div>

            <form method="POST">

                <?php if ($status == "belum check-in") { ?>

                    <button type="submit" name="checkin" class="btn">
                        CHECK IN
                    </button>

                    <button type="submit" name="batal" class="btn">
                        BATALKAN
                    </button>

                <?php } elseif ($status == "sudah check-in") { ?>

                    <button class="btn btn-disabled" disabled>
                        SUDAH CHECK IN
                    </button>

                <?php } elseif ($status == "dibatalkan") { ?>

                    <button class="btn btn-disabled" disabled>
                        ANTRIAN DIBATALKAN
                    </button>

                <?php } ?>

            </form>

        </div>
    </div>

</body>

</html>