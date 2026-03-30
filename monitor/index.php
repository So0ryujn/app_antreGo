<?php
include "../koneksi.php";

// Ambil data antrian hari ini
$tanggal = date('Y-m-d');
$query = "SELECT * FROM tbl_antrian WHERE tanggal = ? ORDER BY no_antrian ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $tanggal);
$stmt->execute();
$result = $stmt->get_result();

$antrian_list = [];
while ($row = $result->fetch_assoc()) {
    $antrian_list[] = $row;
}

// Format tanggal Indonesia
$hari_indonesia = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$hari_inggris = date('l');
$hari = $hari_indonesia[$hari_inggris];
$tanggal_display = date('d M Y');
$jam_display = date('H.i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antre - Monitor Display</title>
    <link rel="stylesheet" href="monitor/monitor.css">
    <meta http-equiv="refresh" content="30">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', Helvetica, sans-serif;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Berubah dari center ke flex-start */
            min-height: 100vh;
            margin: 0;
            padding: 0; /* Padding dihilangkan */
        }

        .container {
            width: 100%;
            max-width: 100%; /* Full width */
            background-color: white;
            padding: 0px;
        }

        /* Header Styles - Paling pojok */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start; /* Rata atas */
            margin: 0;
            padding: 10px 20px; /* Padding kecil untuk spacing */
            width: 100%;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-image {
            height: 50px; /* Sedikit lebih kecil */
            width: auto;
            object-fit: contain;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text .antre-text {
            font-size: 36px; /* Lebih kecil */
            font-weight: bold;
            color: #333333;
            line-height: 1;
            margin-bottom: 2px;
        }

        .logo-text .subtitle {
            font-size: 10px; /* Lebih kecil */
            color: #999999;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .datetime {
            text-align: right;
        }

        .datetime .day {
            font-size: 12px; /* Lebih kecil */
            color: #666666;
            margin-bottom: 2px;
            font-weight: normal;
        }

        .datetime .time {
            font-size: 28px; /* Lebih kecil */
            font-weight: bold;
            color: #333333;
            line-height: 1;
        }

        /* Queue Display Styles */
        .queue-display {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
            padding: 0 20px; /* Padding kiri kanan untuk konten */
        }

        .queue-row {
            display: flex;
            align-items: center;
            background-color: #f5f5f5;
            border-left: 8px solid;
        }

        /* Warna border sesuai jenis antrian */
        .queue-row.umum {
            border-left-color: #4a90e2; /* Biru untuk Umum */
        }

        .queue-row.prioritas {
            border-left-color: #e74c3c; /* Merah untuk Prioritas */
        }

        .queue-code {
            font-weight: bold;
            font-size: 28px;
            padding: 20px 25px;
            min-width: 100px;
            text-align: center;
            letter-spacing: 1px;
            color: white;
        }

        /* Warna background kode sesuai jenis antrian */
        .queue-row.umum .queue-code {
            background-color: #4a90e2;
        }

        .queue-row.prioritas .queue-code {
            background-color: #e74c3c;
        }

        .queue-name {
            color: #333333;
            font-size: 24px;
            padding: 20px 25px;
            font-weight: 500;
        }

        /* Style untuk antrian yang sedang dipanggil */
        .queue-row.calling.umum {
            border-left-color: #2170c1;
        }

        .queue-row.calling.prioritas {
            border-left-color: #c0392b;
        }

        .queue-row.calling.umum .queue-code {
            background-color: #2170c1;
        }

        .queue-row.calling.prioritas .queue-code {
            background-color: #c0392b;
        }

        .calling-badge {
            background-color: #e74c3c;
            color: white;
            padding: 5px 12px;
            font-size: 14px;
            font-weight: bold;
            margin-right: 20px;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50% {
                opacity: 1;
            }
            51%, 100% {
                opacity: 0.6;
            }
        }

        .empty-queue {
            text-align: center;
            padding: 40px 20px;
            background-color: #f8f9fa;
            color: #999;
            font-size: 18px;
            margin-top: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: center;
                gap: 10px;
                padding: 10px;
            }

            .logo-area {
                width: 100%;
                justify-content: center;
            }

            .datetime {
                width: 100%;
                text-align: center;
            }

            .logo-text .antre-text {
                font-size: 28px;
            }

            .datetime .time {
                font-size: 24px;
            }

            .queue-row {
                flex-direction: column;
                text-align: center;
            }

            .queue-code {
                width: 100%;
                padding: 15px;
                font-size: 24px;
            }

            .queue-name {
                width: 100%;
                padding: 15px;
                font-size: 20px;
            }

            .calling-badge {
                margin: 0 0 15px 0;
            }
        }

        /* Untuk tampilan TV/Monitor besar */
        @media (min-width: 1200px) {
            .logo-image {
                height: 60px;
            }

            .logo-text .antre-text {
                font-size: 42px;
            }

            .datetime .time {
                font-size: 32px;
            }

            .queue-code {
                font-size: 32px;
                padding: 25px 30px;
                min-width: 120px;
            }

            .queue-name {
                font-size: 28px;
                padding: 25px 30px;
            }
        }
    </style>
</head> 
<body>
    <div class="container">
        <!-- Header di pojok atas -->
        <div class="header">
            <!-- Logo di pojok kiri -->
            <div class="logo-area">
                <img src="../asset/logo_antrian.png" alt="GO Logo" class="logo-image">
                <!-- <div class="logo-text">
                    <div class="antre-text">Antre</div>
                    <p class="subtitle">BY PRAKERIN SMEGA</p>
                </div> -->
            </div>
            
            <!-- Jam di pojok kanan -->
            <div class="datetime">
                <p class="day"><?php echo $hari . ', ' . $tanggal_display; ?></p>
                <p class="time"><?php echo $jam_display; ?></p>
            </div>
        </div>

        <!-- Queue Display -->
        <div class="queue-display">
            <?php if (empty($antrian_list)): ?>
                <!-- Tampilan empty state -->
                <div class="empty-queue">
                    <p>Belum ada antrian untuk hari ini</p>
                </div>
            <?php else: ?>
                <?php 
                $counter = 0;
                foreach ($antrian_list as $antrian): 
                    $counter++;
                    // Tentukan jenis antrian: 1,3,5 = U (Umum) | 2,4,6 = P (Prioritas)
                    $jenis = ($counter % 2 == 0) ? 'P' : 'U';
                    $no_display = $antrian['no_antrian'] . $jenis;
                    $kelas_jenis = ($jenis == 'U') ? 'umum' : 'prioritas';
                    
                    // Nama dummy sesuai gambar
                    if ($jenis == 'U') {
                        $nama_pasien = 'Ny. Alexander Fortuna';
                    } else {
                        $nama_pasien = 'Tn. Andi';
                    }
                    
                    // Jika status 1 (sedang dipanggil)
                    $status_class = ($antrian['status'] == '1') ? 'calling' : '';
                    ?>
                    <div class="queue-row <?php echo $kelas_jenis . ' ' . $status_class; ?>">
                        <div class="queue-code"><?php echo $no_display; ?></div>
                        <div class="queue-name"><?php echo $nama_pasien; ?></div>
                        <?php if ($antrian['status'] == '1'): ?>
                            <div class="calling-badge">DIPANGGIL</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto refresh setiap 30 detik
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>