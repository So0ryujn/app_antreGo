<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];
$tanggal = date("Y-m-d");
$id_category = 1;

// cek apakah user sudah ambil antrean
$cek = mysqli_query($conn,"SELECT * FROM antrian 
WHERE id_user='$id_user' AND tanggal='$tanggal' AND id_category='$id_category'");

$data_cek = mysqli_fetch_assoc($cek);

// proses ambil nomor
if(isset($_POST['ambil'])){

$query = mysqli_query($conn,"SELECT no_antrian FROM antrian
WHERE tanggal='$tanggal' AND id_category='$id_category'
ORDER BY id_antri DESC LIMIT 1");

$data = mysqli_fetch_assoc($query);

if($data){
    $last = substr($data['no_antrian'],1);
    $no = $last + 1;
}else{
    $no = 1;
}

$no_antrian = "U".str_pad($no,3,"0",STR_PAD_LEFT);

mysqli_query($conn,"INSERT INTO antrian
(id_user,id_category,tanggal,no_antrian,status)
VALUES
('$id_user','$id_category','$tanggal','$no_antrian','belum check-in')");

header("Location: struck_umum.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Antrian Umum</title>
    <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:"Segoe UI", sans-serif;
    }

    body{
        background:linear-gradient(180deg,#f6ffff,#ffffff);
    }

    .navbar{
        width:90%;
        margin:20px auto;
        padding:15px 25px;
        background:#fff3f0;
        border-radius:15px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        box-shadow:0 6px 15px rgba(0,0,0,0.08);
    }

    .nav-link{
        text-decoration:none;
        color:#1e88e5;
        font-weight:600;
    }

    .nav-link:hover{
        text-decoration:underline;
    }

    .logo{
        display:flex;
        align-items:center;
        gap:10px;
        font-weight:700;
        font-size:18px;
    }

    .logo img{
        width:110px;
        height:auto;
        object-fit:contain;
    }

    .logout{
        text-decoration:none;
        color:#000;
        font-weight:600;
    }

    /* HERO */
    .container{
        text-align:center;
        margin-top:60px;
    }

    .title{
        font-size:48px;
        font-weight:800;
    }

    .title span{
        color:#c7d2fe;
    }

    .subtitle{
        max-width:550px;
        margin:15px auto 30px;
        color:#555;
    }

    /* CARD */
    .card{
        width:80%;
        max-width:900px;
        margin:40px auto;
        background:#e0e7ff;
        padding:40px 20px;
        border-radius:25px;
        box-shadow:0 15px 30px rgba(0,0,0,0.1);
    }

    .queue-box{
        background:white;
        border:2px solid #aaa;
        border-radius:20px;
        width:85%;
        margin:0 auto 30px;
        padding:40px;
        font-size:90px;
        font-weight:800;
    }

    .btn{
        display:inline-block;
        padding:18px 40px;
        background:linear-gradient(135deg,#bbf7d0,#86efac);
        border-radius:30px;
        font-size:18px;
        font-weight:700;
        text-decoration:none;
        color:black;
        box-shadow:0 10px 20px rgba(0,0,0,0.15);
    }

    .btn:hover{
        transform:translateY(-2px);
    }

    @media(max-width:768px){
        .title{font-size:32px}
        .navbar{width:90%}
        .queue-box{font-size:60px}
    }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="logo">
            <a href="index.php"><img src="asset/logo_antrian.png" alt="Logo"></a>
        </div>
        <div style="display:flex; gap:20px; align-items:center;">
            <a href="riwayat.php" class="nav-link">Riwayat</a>
            <a href="login.php" class="logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="title">
            Selamat Datang di <span>AntreGo</span>
        </div>

        <div class="subtitle">
            Permudah antrian Anda dengan sistem digital yang cepat,
            praktis, dan efisien. Nikmati layanan tanpa antre panjang
            dengan pengalaman yang lebih nyaman.
        </div>

        <div class="card">
            <?php if($data_cek){ ?>

                <div class="queue-box"><?php echo $data_cek['no_antrian']; ?></div>

                <a href="struck_umum.php" class="btn">Lihat Struk</a>

            <?php }else{ ?>

                <div class="queue-box">---</div>

                <form method="POST">
                    <button type="submit" name="ambil" class="btn">Ambil Nomor</button>
                </form>

            <?php } ?>
        </div>
    </div>

</body>
</html>
    