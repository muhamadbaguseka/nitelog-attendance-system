<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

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

        .background{
            position:absolute;
            width:100%;
            height:100vh;
            background:url('{{ asset('images/background.png') }}');
            background-size:cover;
            background-position:center;
            filter:blur(5px);
            opacity:0.4;
            z-index:-2;
        }

        .overlay{
            position:absolute;
            width:100%;
            height:100vh;
            background:rgba(0,0,0,0.35);
            z-index:-1;
        }

        .signup-box{
            width:700px;
            height:800px;
            background:rgba(0,0,0,0.55);
            border-radius:40px;
            backdrop-filter:blur(18px);
            box-shadow:0 0 40px rgba(0,0,0,0.5);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px 0;
        }

        .content{
            width:380px;
            text-align:center;
        }

        .logo{
            width:170px;
            margin-top:20px;
            margin-bottom:25px;
        }

        .label{
            text-align:left;
            font-size:22px;
            font-weight:900;
            color:white;
            margin-bottom:10px;
            font-style:italic;
        }

        .input-box{
            width:100%;
            height:45px;
            border:none;
            border-bottom:2px solid white;
            background:transparent;
            color:white;
            font-size:20px;
            outline:none;
            margin-bottom:35px;
        }

        .btn{
            width:190px;
            height:50px;
            border:none;
            border-radius:40px;
            background:#ff1020;
            color:white;
            font-size:22px;
            font-weight:900;
            font-style:italic;
            cursor:pointer;
            transition:0.3s;
            margin-top:10px;
        }

        .btn:hover{
            transform:scale(1.05);
            background:#ff2d3b;
        }

        .login{
            margin-top:10px;
            color:#ddd;
            font-style:italic;
        }

        .login a{
            color:#ff1020;
            text-decoration:none;
        }

        .error{
            width:100%;
            padding:14px;
            background:#ff1020;
            border-radius:15px;
            margin-bottom:20px;
            color:white;
        }

    </style>

</head>

<body>

    <div class="background"></div>
    <div class="overlay"></div>

    <div class="signup-box">

        <div class="content">

            <img 
                src="{{ asset('images/logonitelog.png') }}"
                class="logo"
            >

            @if($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/signup">

                @csrf

                <div class="label">Nama</div>
                <input type="text" name="nama" class="input-box" required>

                <div class="label">NRP</div>
                <input type="text" name="nrp" class="input-box" required>

                <div class="label">Pangkat</div>
                <input type="text" name="pangkat" class="input-box" required>

                <div class="label">Jabatan</div>
                <input type="text" name="jabatan" class="input-box" required>

                <div class="label">Password</div>
                <input type="password" name="password" class="input-box" required>

                <button type="submit" class="btn">
                    Signup
                </button>

            </form>

            <div class="login">
                Sudah punya akun?
                <a href="/">
                    Login Sekarang
                </a>
            </div>

        </div>

    </div>

</body>
</html>