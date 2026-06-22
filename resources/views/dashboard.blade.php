<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiteLog Dashboard</title>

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

        /* Background */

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

        /* LOGO */

        .logo{
            font-size:50px;
            font-weight:900;
            letter-spacing:2px;
            font-style:italic;
        }

        .logo-btn{
            background:none;
            border:none;
            outline:none;
            box-shadow:none;
            cursor:pointer;
            padding:0;
        }

        .logo-btn:focus{
            outline:none;
            box-shadow:none;
            background:none;
        }

        .logo-btn img{
            width:120px;
            transition:0.35s;
        }

        .logo-btn img:hover{
            transform:scale(1.08);
        }

        /* MENU */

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

        /* SETTINGS */

        .settings{
            font-size:40px;
            cursor:pointer;
        }

        .settings img{
            width:40px;
            transition:0.4s;
        }

        .settings img:hover{
            transform:rotate(90deg) scale(1.08);
        }

        /* CONTENT */

        .container{
            width:100%;
            height:calc(100vh - 100px);
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 70px;
        }

        .left{
            width:50%;
            transform:translateY(-50px);
        }

        .title{
            font-size:110px;
            font-weight:900;
            line-height:0.95;
            margin-bottom:30px;
            font-style:italic;
        }

        .desc{
            font-size:22px;
            line-height:1.5;
            color:#ddd;
            width:85%;
            margin-bottom:50px;
        }

        /* BUTTON */

        .btn-link{
            text-decoration:none;
        }

        .btn{
            background:#ff1d25;
            color:white;
            border:none;
            padding:16px 45px;
            border-radius:50px;
            font-size:22px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
            box-shadow:0 0 25px rgba(255,0,0,0.3);
        }

        .btn:hover{
            transform:scale(1.05);
            background:#ff3138;
        }

        /* RIGHT */

        .right{
            width:45%;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .logo-image{
            width:90%;
            margin-top:-40px;
            margin-right:150px;
            animation:float 4s ease-in-out infinite;
        }

        @keyframes float{

            0%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-15px);
            }

            100%{
                transform:translateY(0px);
            }

        }

        /* FOOTER */

        .footer{
            position:absolute;
            bottom:20px;
            width:100%;
            text-align:center;
            font-size:18px;
            color:#ccc;
        }

        /* RESPONSIVE */

        @media(max-width:1200px){

            .title{
                font-size:80px;
            }

            .desc{
                font-size:18px;
            }

            .btn{
                font-size:22px;
                padding:18px 50px;
            }

        }

        @media(max-width:900px){

            body{
                overflow:auto;
            }

            .container{
                flex-direction:column;
                text-align:center;
                padding:20px;
            }

            .left{
                width:100%;
                margin-top:30px;
            }

            .right{
                width:100%;
            }

            .title{
                font-size:60px;
            }

            .desc{
                width:100%;
            }

            .menu{
                display:none;
            }

            .logo-image{
                width:70%;
                margin-top:30px;
            }

        }

    </style>

</head>

<body>

    <!-- Background -->
    <div class="background"></div>
    <div class="overlay"></div>

    <!-- NAVBAR -->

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

    <!-- CONTENT -->

    <div class="container">

        <div class="left">

            <div class="title">
                Selamat <br>
                Datang. <br>
                di NiteLog
            </div>

            <div class="desc">
                NiteLog (Night Logging System) merupakan sistem informasi absensi malam berbasis web yang digunakan untuk pencatatan dan monitoring kehadiran anggota secara digital.
            </div>

            <a href="/absensi" class="btn-link">

                <button class="btn">
                    Absen Sekarang !
                </button>

            </a>

        </div>

        <div class="right">

            <img 
                src="{{ asset('images/dasboardlogo.png') }}"
                class="logo-image"
            >

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</body>
</html>