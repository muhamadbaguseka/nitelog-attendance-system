<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiteLog - Ganti Sandi</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#111;
            color:white;
            overflow:hidden;
        }

        .background{
            position:absolute;
            width:100%;
            height:100vh;
            top:0;
            left:0;
            background:url('{{ asset('images/background.png') }}');
            background-size:cover;
            background-position:center;
            z-index:-2;
        }

        .overlay{
            position:absolute;
            width:100%;
            height:100vh;
            background:linear-gradient(
                to right,
                rgba(0,0,0,0.85),
                rgba(0,0,0,0.45)
            );
            z-index:-1;
        }

        /* NAVBAR */
        nav{
            width:100%;
            padding:30px 50px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo-btn{
            background:none;
            border:none;
            outline:none;
            box-shadow:none;
            cursor:pointer;
            padding:0;
        }

        .logo-btn img{
            width:120px;
            transition:0.35s;
        }

        .logo-btn img:hover{
            transform:scale(1.08);
        }

        .menu{
            display:flex;
            gap:70px;
        }

        .menu a{
            color:white;
            text-decoration:none;
            font-size:18px;
            font-weight:700;
            transition:0.3s;
        }

        .menu a:hover{
            color:#ff1d25;
        }

        .settings img{
            width:40px;
            transition:0.4s;
            cursor:pointer;
        }

        .settings img:hover{
            transform:rotate(90deg) scale(1.08);
        }

        /* CONTENT */
        .container{
            width:100%;
            height:calc(100vh - 100px);
            display:flex;
            justify-content:center;
            align-items:center;
            margin-top:-20px;
        }

        .profile-box{
            width:920px;
            height:520px;
            background:rgba(70,70,75,0.93);
            border-radius:55px;
            box-shadow:
                0 25px 60px rgba(0,0,0,0.45),
                inset 0 4px 10px rgba(255,255,255,0.05),
                inset 0 -8px 20px rgba(0,0,0,0.25);
            display:flex;
            padding:28px 35px;
        }

        .sidebar{
            width:145px;
            height:100%;
            background:#f1f1f1;
            border-radius:80px;
            display:flex;
            flex-direction:column;
            align-items:center;
            padding-top:35px;
            gap:30px;
            box-shadow:inset 0 0 12px rgba(0,0,0,0.15);
        }

        .icon-lock{
            width:62px;
        }

        .icon-profile{
            width: 62px;
            transition: transform 0.35s ease, filter 0.35s ease;
        }

        /* Efek saat mouse diarahkan */
        .sidebar a:hover .icon-profile{
            transform: scale(1.15) rotate(6deg);
            filter: drop-shadow(0 0 10px rgba(255, 29, 37, 0.7));
        }

        /* Efek saat ikon sedang dibuka (opsional) */
        .sidebar a:active .icon-profile{
            transform: scale(0.95);
        }

        .main{
            flex:1;
            padding-left:35px;
        }

        .title{
            font-size:72px;
            font-weight:900;
            font-style:italic;
            margin-bottom:55px;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:55px 80px;
        }

        .field label{
            display:block;
            font-size:36px;
            color:#f3f3f3;
            margin-bottom:12px;
        }

        .value{
            font-size:18px;
            color:white;
            padding-bottom:10px;
            border-bottom:2px solid rgba(255,255,255,0.85);
            min-height:45px;
        }

        .password-input{
            width:100%;
            background:transparent;
            border:none;
            outline:none;
            color:white;
            font-size:28px;
            padding-bottom:10px;
            border-bottom:2px solid rgba(255,255,255,0.85);
        }

        .save-btn{
            background:#ff1d25;
            color:white;
            border:none;
            padding:14px 50px;
            border-radius:50px;
            font-size:30px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
            margin-top:40px;
        }

        .save-btn:hover{
            transform:scale(1.05);
            background:#ff3138;
        }

        .footer{
            position:absolute;
            bottom:20px;
            width:100%;
            text-align:center;
            font-size:18px;
            color:#ccc;
        }
    </style>
</head>
<body>

<div class="background"></div>
<div class="overlay"></div>

<nav>
    <div class="logo">
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="logo-btn">
                <img src="{{ asset('images/logonitelog.png') }}">
            </button>
        </form>
    </div>

    <div class="menu">
        <a href="/dashboard">Home</a>
        <a href="/absensi">Absensi</a>
        <a href="/riwayat">Riwayat</a>
        <a href="/tentang">Tentang</a>
    </div>

    <div class="settings">
        <a href="/profile">
            <img src="{{ asset('images/gear.png') }}">
        </a>
    </div>
</nav>

<div class="container">
    <div class="profile-box">

        <div class="sidebar">
            <a href="/profile">
                <img src="{{ asset('images/profile-icon.png') }}" class="icon-profile">
            </a>

            <a href="/ganti-sandi">
                <img src="{{ asset('images/lock-icon.png') }}" class="icon-lock">
            </a>
        </div>

        <div class="main">
            <div class="title">Ganti Sandi</div>

            <form action="/ganti-sandi" method="POST">
                @csrf

                <div class="grid">
                    <div class="field">
                        <label>Nama</label>
                        <div class="value">{{ Auth::user()->nama }}</div>
                    </div>

                    <div class="field">
                        <label>NRP</label>
                        <div class="value">{{ Auth::user()->nrp }}</div>
                    </div>

                    <div class="field">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="password-input" required>
                    </div>

                    <div class="field" style="display:flex; align-items:flex-end;">
                        <button type="submit" class="save-btn">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

<div class="footer">
    NiteLog | Sistem Informasi Absensi Malam
</div>

</body>
</html>