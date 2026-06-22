<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiteLog Absensi</title>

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

        /* BACKGROUND */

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

        .logo img{
            width:120px;
            transition:0.3s;
        }

        .logo img:hover{
            transform:scale(1.05);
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
            cursor:pointer;
            transition:0.4s;
        }

        .settings img:hover{
            transform:rotate(90deg) scale(1.08);
        }

        /* CONTAINER */

        .container{
            width:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin-top:10px;
        }

        /* BOX */

        .box{
            width:1160px;
            height:760px;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(12px);
            border-radius:40px;
            padding:40px 80px;
            box-shadow:0 0 35px rgba(0,0,0,0.4);
            transform:scale(0.80);
            transform-origin:center;
            margin-top:-60px;
        }

        /* TITLE */

        .title{
            text-align:center;
            font-size:72px;
            font-weight:900;
            font-style:italic;
            margin-bottom:50px;
        }

        /* FORM GRID */

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:50px 120px;
        }

        /* LABEL */

        .label{
            font-size:38px;
            font-style:italic;
            margin-bottom:10px;
        }

        /* INPUT */

        .input{
            width:100%;
            height:70px;
            border:4px solid rgba(255,255,255,0.9);
            border-radius:50px;
            background:transparent;
            padding:0 25px;
            color:white;
            font-size:24px;
            outline:none;
        }

        /* STATUS */

        .status-area{
            width:100%;
            display:flex;
            justify-content:center;
            margin-top:50px;
        }

        .status-box{
            width:420px;
        }

        select{
            width:100%;
            height:70px;
            border-radius:50px;
            border:4px solid rgba(255,255,255,0.9);

            background:transparent;

            color:white;
            font-size:24px;
            padding:0 25px;
            outline:none;

            backdrop-filter:blur(10px);
        }

        option{
            background:#111;
            color:white;
        }

        /* BUTTON */

        .btn-area{
            width:100%;
            display:flex;
            justify-content:center;
            margin-top:50px;
        }

        .btn{
            width:230px;
            height:78px;
            border:none;
            border-radius:50px;
            background:#ff1d25;
            color:white;
            font-size:34px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            transform:scale(1.05);
            background:#ff3138;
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

    </style>

</head>

<body>

    <!-- BACKGROUND -->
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

    <!-- CONTENT -->
    <div class="container">

        <div class="box">

            <div class="title">
                ABSENSI
            </div>

            <form method="POST" action="/absen">

                @csrf

                <div class="form-grid">

                    <!-- LEFT -->

                    <div>

                        <div class="label">
                            Nama
                        </div>

                        <input 
                            type="text"
                            class="input"
                            value="{{ auth()->user()->nama ?? '' }}"
                            readonly
                        >

                    </div>

                    <!-- RIGHT -->

                    <div>

                        <div class="label">
                            NRP
                        </div>

                        <input 
                            type="text"
                            class="input"
                            value="{{ auth()->user()->nrp ?? '' }}"
                            readonly
                        >

                    </div>

                    <!-- LEFT -->

                    <div>

                        <div class="label">
                            Tanggal
                        </div>

                        <input 
                            type="text"
                            class="input"
                            value="{{ date('d M Y') }}"
                            readonly
                        >

                    </div>

                    <!-- RIGHT -->

                    <div>

                        <div class="label">
                            Waktu
                        </div>

                        <input 
                            type="text"
                            class="input"
                            value="{{ date('H:i:s') }}"
                            readonly
                        >

                    </div>

                </div>

                <!-- STATUS -->

                <div class="status-area">

                    <div class="status-box">

                        <div class="label">
                            Status
                        </div>

                        <select name="status">

                            <option value="Hadir">
                                Hadir
                            </option>

                            <option value="Izin">
                                Izin
                            </option>

                            <option value="Sakit">
                                Sakit
                            </option>

                            <option value="Dinas">
                                Dinas
                            </option>

                            <option value="Lepas Dinas">
                                Lepas Dinas
                            </option>
                            
                            <option value="Cuti">
                                Cuti
                            </option>

                            <option value="Terlambat">
                                Terlambat
                            </option>

                            <option value="DIK">
                                DIK
                            </option>

                            <option value="Hamil">
                                Hamil
                            </option>

                        </select>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="btn-area">

                    <button type="submit" class="btn">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</body>
</html>