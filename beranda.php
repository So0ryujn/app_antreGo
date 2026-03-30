<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AntreGo</title>
    <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:"Segoe UI", sans-serif;
    }

    body{
        background:#f8fafc;
        color:#111;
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

    .signup{
        text-decoration:none;
        color:#000;
        font-weight:600;
    }

    .hero{
        text-align:center;
        margin-top:50px;
        padding:0 20px;
    }

    .hero h1{
        font-size:42px;
        margin-bottom:15px;
    }

    .hero span{
        color:#a5b4fc;
        font-weight:800;
    }

    .hero p{
        max-width:600px;
        margin:auto;
        color:#555;
    }

    .btn{
        display:inline-block;
        margin-top:25px;
        padding:14px 35px;
        background:#ff7b7b;
        color:white;
        border-radius:10px;
        font-weight:700;
        text-decoration:none;
        box-shadow:0 6px 12px rgba(255,123,123,0.4);
    }

    .section{
        width:85%;
        margin:60px auto;
        display:flex;
        align-items:center;
        gap:40px;
    }

    .text{flex:1}
    .text h2{margin-bottom:15px}
    .text p{line-height:1.6;color:#333}

    .image{flex:1;text-align:center}
    .image img{width:280px}

    .steps{
        width:85%;
        margin:40px auto;
    }

    .steps h2{margin-bottom:15px}
    .steps li{margin-bottom:8px}

    @media(max-width:768px){
        .section{
            flex-direction:column;
            text-align:center;
        }

        .hero h1{
            font-size:30px;
        }
    }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="asset/logo_antrian.png" alt="AntreGo">
        </div>
        <a href="register.php" class="signup">Sign Up</a>
    </div>

    <div class="hero">
        <h1>Selamat Datang di <span>AntreGo</span></h1>
        <p>
            Permudah antrian Anda dengan sistem digital yang cepat, praktis, dan efisien.
            Nikmati layanan tanpa antre panjang dengan pengalaman yang lebih nyaman.
        </p>
    </div>

    <div class="section" id="about">
        <div class="text">
            <h2>Apa itu AntreGo</h2>
            <p>
                AntreGo adalah platform sistem antrean digital berbasis web yang
                memudahkan pengguna mengambil nomor antrean secara online tanpa harus datang lebih awal.
                Pengguna dapat memantau status antrean secara transparan dan mengatur waktu kedatangan
                dengan lebih efisien.
                <br><br>
                AntreGo hadir untuk meningkatkan kenyamanan, mengurangi kepadatan antrean,
                dan memberikan pengalaman layanan yang cepat serta profesional.
            </p>
        </div>

        <div class="image">
            <img src="asset/antre.jpg" alt="Ilustrasi antre">
        </div>
    </div>

    <div class="steps">
        <h2>Cara Menggunakan AntreGo</h2>
        <ol>
            <li>Buka website AntreGo melalui browser</li>
            <li>Buat akun terlebih dahulu</li>
            <li>Login ke sistem</li>
            <li>Pilih layanan</li>
            <li>Ambil nomor antrean online</li>
            <li>Pantau status antrean dan datang saat giliran mendekat</li>
        </ol>
    </div>

</body>
</html>