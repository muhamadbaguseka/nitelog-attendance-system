<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang NiteLog</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            width:100%;
            min-height:100vh;
            overflow:hidden;
            background:#111;
            position:relative;
            color:white;
        }

        /* Background */

        .background{
            position:absolute;
            width:100%;
            height:100%;
            top:0;
            left:0;
            background:url('{{ asset('images/background.png') }}');
            background-size:cover;
            background-position:center;
            z-index:-2;
            opacity:0.35;
        }

        .overlay{
            position:absolute;
            width:100%;
            height:100%;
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

.logo{
    font-size:50px;
    font-weight:900;
    letter-spacing:2px;
    font-style:italic;
}

.logo img{
    width:120px;
    transition:0.35s;
}

.logo img:hover{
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

        /* MAIN */

        .container{
            width:100%;
            min-height:calc(100vh - 100px);
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 70px 50px 70px;
            margin-top:-20px;
        }

        /* LEFT */

        .left{
            width:52%;
        }

        .title{
            font-size:60px;
            font-weight:900;
            font-style:italic;
            margin-bottom:30px;
            line-height:1;
        }

        .desc{
            font-size:21px;
            line-height:1.7;
            color:#ddd;
            text-align:justify;
            margin-bottom:40px;
        }

        .tujuan-title{
            font-size:42px;
            font-weight:900;
            font-style:italic;
            margin-bottom:25px;
        }

        .tujuan-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .tujuan-card{
            background:#ff1d25;
            border-radius:25px;
            padding:22px;
            font-size:18px;
            line-height:1.5;
            box-shadow:0 0 20px rgba(255,0,0,0.25);
            transition:0.3s;
        }

        .tujuan-card:hover{
            transform:translateY(-5px);
            background:#ff3138;
        }

        /* RIGHT */

        .right{
            width:40%;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .logo-box{
            width:500px;
            height:300px;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.15);
            border-radius:45px;
            display:flex;
            justify-content:center;
            align-items:center;
            backdrop-filter:blur(10px);
            box-shadow:0 0 35px rgba(255,255,255,0.08);
        }

        .big-logo{
            width:370px;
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

            body{
                overflow:auto;
            }

            .container{
                flex-direction:column;
                gap:50px;
                padding:30px;
            }

            .left,
            .right{
                width:100%;
            }

            .title{
                font-size:60px;
            }

            .desc{
                font-size:18px;
            }

            .tujuan-grid{
                grid-template-columns:1fr;
            }

            .logo-box{
                width:90%;
                height:auto;
                padding:50px;
            }

            .big-logo{
                width:250px;
            }

        }

        @media(max-width:900px){

            .menu{
                display:none;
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
            <img src="{{ asset('images/logonitelog.png') }}">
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

    <!-- MAIN -->

    <div class="container">

        <!-- LEFT -->

        <div class="left">

            <div class="title">
                Tentang NiteLog
            </div>

            <div class="desc">
                    NiteLog (Night Logging System) merupakan sistem informasi absensi malam berbasis web yang digunakan untuk pencatatan 
                    dan monitoring kehadiran anggota secara digital.Sistem ini dirancang untuk mempermudah proses absensi malam agar lebih 
                    cepat, modern, aman, dan efisien dibandingkan metode manual.Dengan NiteLog, data kehadiran dapat tersimpan secara otomatis
                    terstruktur, dan dapat diakses kapan saja oleh Admin maupun Anggota.
            </div>

            <div class="tujuan-title">
                Tujuan NiteLog
            </div>

            <div class="tujuan-grid">

                <div class="tujuan-card">
                    Meningkatkan efektivitas dan efisiensi proses absensi malam secara digital.
                </div>

                <div class="tujuan-card">
                    Mengurangi kesalahan pencatatan data kehadiran anggota.
                </div>

                <div class="tujuan-card">
                    Menyediakan riwayat dan monitoring absensi secara realtime.
                </div>

                <div class="tujuan-card">
                    Mendukung transparansi dan keamanan data absensi anggota.
                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right">

            <div class="logo-box">

                <img 
                    src="{{ asset('images/logonitelog.png') }}"
                    class="big-logo"
                >

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</body>
</html>