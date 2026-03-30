<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login User</title>

        <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Segoe UI;height:100vh;display:flex;background:#f4f7fb}

        .container{display:flex;width:100%}

        .left{
            flex:1;
            background:white;
            display:flex;
            justify-content:center;
            align-items:center;
            border-right:2px solid #e6e9ef;
        }

        .left img{width:260px}

        .right{
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .form-box{width:350px}

        .form-box h2{
            font-size:28px;
            margin-bottom:25px;
            font-weight:700;
        }

        .input-group{margin-bottom:18px}
        .input-group label{font-size:14px;margin-bottom:6px;display:block;color:#444}

        .input-group input{
            width:100%;
            padding:12px;
            border-radius:8px;
            border:1.5px solid #dce1ea;
            transition:0.2s;
        }

        .input-group input:focus{
            border-color:#1a73e8;
            outline:none;
        }

        .btn{
            width:100%;
            padding:13px;
            border:none;
            border-radius:8px;
            background:#1a73e8;
            color:white;
            font-weight:600;
            cursor:pointer;
        }

        .btn:hover{background:#1558b0}

        .error{
            background:#fde2e2;
            color:#b30000;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            text-align:center;
        }

        .bottom{
            margin-top:15px;
            text-align:center;
        }

        .bottom a{
            color:#1a73e8;
            text-decoration:none;
            font-weight:600;
        }

        @media(max-width:768px){
            .left{display:none}
        }
        </style>
</head>
<body>
    <div class="container">

        <div class="left">
            <img src="asset/logo_antrian.png" alt="Logo">
        </div>

        <div class="right">
            <div class="form-box">
                <h2>Register</h2>

                <?php if(isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="proses_register.php">
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="email@gmail.com">
                    </div>

                    <div class="input-group">
                        <label>Name</label>
                        <input type="name" name="name" required placeholder="Enter your name">
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Enter your password">
                    </div>

                    <button class="btn">Register</button>
                </form>

                <div class="bottom">
                    Sudah punya akun? <a href="login.php">Login</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>