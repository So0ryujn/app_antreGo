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
        background:linear-gradient(180deg,#f6ffff,#ffffff);
        color:#333;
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

    .container{
        text-align:center;
        margin-top:60px;
        padding:0 20px;
    }

    .container h1{
        font-size:48px;
        font-weight:800;
    }

    .container span{
        color:#c7d2fe;
    }

    .container p{
        max-width:550px;
        margin:15px auto 30px;
        color:#555;
    }

    .categories{
        display:flex;
        justify-content:center;
        gap:120px;
        margin-top:20px;
    }

    .category{
        text-align:left;
    }

    .category ul{
        list-style:none;
        padding:0;
    }

    .category li{
        margin-bottom:6px;
    }

    .buttons{
        display:flex;
        justify-content:center;
        gap:40px;
        margin-top:40px;
    }

    .button{
        width:260px;
        padding:30px;
        border:none;
        border-radius:20px;
        font-size:22px;
        font-weight:800;
        cursor:pointer;
        box-shadow:0 10px 20px rgba(0,0,0,0.15);
    }

    .button a{
        color:black;
        text-decoration:none;
    }

    .general{
        background:linear-gradient(135deg,#fda4ff,#f9a8d4);
    }

    .priority{
        background:linear-gradient(135deg,#fb7185,#fda4af);
    }

    @media(max-width:768px){
        .categories{
            flex-direction:column;
            gap:20px;
            align-items:center;
        }

        .buttons{
            flex-direction:column;
            align-items:center;
        }

        .container h1{
            font-size:32px;
        }

        .header{
            width:90%;
        }

        .logo img{
            height:50px;
        }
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
        <h1>Selamat Datang di <span>AntreGo</span></h1>
        <p>
            Permudah antrian Anda dengan sistem digital yang cepat,
            praktis, dan efisien. Nikmati layanan tanpa antre panjang
            dengan pengalaman yang lebih nyaman.
        </p>

        <div class="categories">
            <div class="category">
                <strong>Untuk Pasien :</strong>
                <ul>
                    <li>1. Batuk</li>
                    <li>2. Pilek/Flu</li>
                    <li>3. Demam</li>
                    <li>4. Gejala Ringan</li>
                    <li>5. Anak</li>
                </ul>
            </div>

            <div class="category">
                <strong>Untuk Pasien :</strong>
                <ul>
                    <li>1. Lansia</li>
                    <li>2. Ibu Hamil</li>
                    <li>3. Disabilitas</li>
                </ul>
            </div>
        </div>

        <div class="buttons">
            <button class="button general">
                <a href="ambil_antriumum.php">ANTREAN UMUM</a>
            </button>

            <button class="button priority">
                <a href="ambil_antriprioritas.php">ANTREAN PRIORITAS</a>
            </button>
        </div>
    </div>

</body>
</html>