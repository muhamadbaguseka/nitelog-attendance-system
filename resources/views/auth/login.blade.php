<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiteLog Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            width:100%;
            height:100vh;
            overflow:hidden;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#111;
            position:relative;
        }

        /* Background */
        .background{
            position:absolute;
            width:100%;
            height:100vh;
            background:url('{{ asset('images/background.png') }}');
            background-size:cover;
            background-position:center;
            opacity:0.4;
            z-index:-2;
        }

        /* Overlay */
        .overlay{
            position:absolute;
            width:100%;
            height:100vh;
            background:rgba(0,0,0,0.35);
            z-index:-1;
        }

        /* Login Box */
        .login-box{
            width:600px;
            height:560px;
            background:rgba(0,0,0,0.55);
            border-radius:40px;
            backdrop-filter:blur(18px);
            box-shadow:0 0 40px rgba(0,0,0,0.5);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .content{
            width:460px;
            text-align:center;
        }

        /* Logo */
        .logo-link{
            display:inline-block;
            margin-bottom:10px;
            margin-top:10px;
        }

        .logo{
            width:200px;
            transition:0.3s;
        }

        .logo:hover{
            transform:scale(1.05);
        }

        .subtitle{
            color:#ddd;
            font-size:20px;
            font-style:italic;
            margin-bottom:10px;
        }

        /* Label */
        .label{
            text-align:left;
            font-size:28px;
            font-weight:900;
            color:white;
            margin-bottom:5px;
            font-style:italic;
        }

        /* Input */
        .input-box{
            width:100%;
            height:55px;
            border:2px solid rgba(255,255,255,0.8);
            border-radius:40px;
            padding:0 25px;
            background:transparent;
            color:white;
            font-size:18px;
            outline:none;
            margin-bottom:30px;
        }

        .input-box::placeholder{
            color:#ccc;
        }

        /* Forgot */
        .forgot{
            text-align:right;
            margin-top:-25px;
            margin-bottom:35px;
        }

        .forgot a{
            color:red;
            text-decoration:none;
            font-style:italic;
            cursor:pointer;
        }

        /* Button */
        .btn{
            width:230px;
            height:58px;
            border:none;
            border-radius:40px;
            background:#ff1020;
            color:white;
            font-size:28px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            transform:scale(1.05);
            background:#ff2d3b;
        }

        /* Signup */
        .signup{
            margin-top:18px;
            color:#ddd;
            font-size:18px;
            font-style:italic;
        }

        .signup a{
            color:#ff1020;
            text-decoration:none;
        }

        /* Error */
        .error{
            width:100%;
            padding:14px;
            background:#ff1020;
            border-radius:15px;
            margin-bottom:20px;
            color:white;
        }

        /* Success */
        .success{
            width:100%;
            padding:14px;
            background:#17a34a;
            border-radius:15px;
            margin-bottom:20px;
            color:white;
        }

        /* Popup */
        .popup-overlay{
            position:fixed;
            width:100%;
            height:100vh;
            background:rgba(0,0,0,0.7);
            display:none;
            justify-content:center;
            align-items:center;
            top:0;
            left:0;
            z-index:999;
        }

        .popup-box{
            width:500px;
            background:#151515;
            border-radius:45px;
            padding:35px;
            text-align:center;
            animation:popupShow 0.3s ease;
        }

        .popup-title{
            font-size:40px;
            font-weight:900;
            color:white;
            font-style:italic;
            margin-bottom:20px;
        }

        .popup-desc{
            font-size:18px;
            color:white;
            line-height:1.5;
            margin-bottom:25px;
        }

        .popup-input{
            width:100%;
            height:55px;
            border:2px solid rgba(255,255,255,0.8);
            border-radius:40px;
            padding:0 25px;
            background:transparent;
            color:white;
            font-size:18px;
            outline:none;
            margin-bottom:25px;
        }

        .popup-btn{
            width:100%;
            height:58px;
            border:none;
            border-radius:40px;
            background:#ff1020;
            color:white;
            font-size:22px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
            margin-bottom:18px;
        }

        .popup-btn:hover{
            transform:scale(1.03);
            background:#ff2d3b;
        }

        .wa-btn{
            display:flex;
            justify-content:center;
            align-items:center;
            width:100%;
            height:58px;
            border-radius:40px;
            background:#535f56;
            color:white;
            font-size:22px;
            font-weight:900;
            font-style:italic;
            text-decoration:none;
            transition:0.3s;
        }

        .wa-btn:hover{
            transform:scale(1.03);
        }

        .popup-close{
            color:#ff1020;
            font-size:23px;
            font-style:italic;
            cursor:pointer;
            margin-top:22px;
        }

        @keyframes popupShow{

            from{
                transform:scale(0.8);
                opacity:0;
            }

            to{
                transform:scale(1);
                opacity:1;
            }
        }

    </style>

</head>

<body>

    <div class="background"></div>
    <div class="overlay"></div>

    <!-- Login Box -->
    <div class="login-box">

        <div class="content">

            <!-- Logo -->
            <a href="/admin-login" class="logo-link">
                <img
                    src="{{ asset('images/logonitelog.png') }}"
                    class="logo"
                >
            </a>

            <div class="subtitle">
                Night Attendance Logging System
            </div>

            <!-- Error -->
            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Success -->
            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="/login">

                @csrf

                <div class="label">
                    NRP
                </div>

                <input
                    type="text"
                    name="nrp"
                    class="input-box"
                    required
                >

                <div class="label">
                    Password
                </div>

                <input
                    type="password"
                    name="password"
                    class="input-box"
                    required
                >

                <div class="forgot">
                    <a onclick="openPopup()">
                        Lupa Password ?
                    </a>
                </div>

                <button type="submit" class="btn">
                    Login
                </button>

            </form>

            <div class="signup">
                Belum Punya Akun?
                <a href="/signup">
                    Daftar Sekarang
                </a>
            </div>

        </div>

    </div>

    <!-- POPUP -->
    <div class="popup-overlay" id="forgotPopup">

        <div class="popup-box">

            <div class="popup-title">
                Reset Password
            </div>

            <div class="popup-desc">
                Masukkan NRP untuk mengirim permintaan reset password ke admin.
            </div>

            <!-- FORM RESET -->
            <form action="/kirim-reset" method="POST">

                @csrf

                <input
                    type="text"
                    name="nrp"
                    class="popup-input"
                    placeholder="Masukkan NRP"
                    required
                >

                <button type="submit" class="popup-btn">
                    Kirim Permintaan
                </button>

            </form>

            <!-- WA -->
            <a
                href="https://wa.me/6285186699983"
                target="_blank"
                class="wa-btn"
            >
                Hubungi Admin
            </a>

            <!-- CLOSE -->
            <div class="popup-close" onclick="closePopup()">
                TUTUP
            </div>

        </div>

    </div>

    <script>

        function openPopup(){
            document.getElementById('forgotPopup').style.display = 'flex';
        }

        function closePopup(){
            document.getElementById('forgotPopup').style.display = 'none';
        }

    </script>

</body>
</html>