{{-- resources/views/admin-login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiteLog Admin Login</title>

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

        /* Dark overlay */
        .overlay{
            position:absolute;
            width:100%;
            height:100vh;
            background:rgba(0,0,0,0.35);
            z-index:-1;
        }

        /* Login box */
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
            position:relative;
        }

        .content{
            width:460px;
            text-align:center;
        }

        /* Logo wrapper */
        .logo-link{
            display:inline-block;
            margin-bottom:10px;
        }

        /* Logo image */
        .logo-link img{
            width:200px;
            height:auto;
            display:block;
            transition:0.35s;
            cursor:pointer;
        }

        .logo-link img:hover{
            transform:scale(1.08);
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
            margin-top:10px;
        }

        .btn:hover{
            transform:scale(1.05);
            background:#ff2d3b;
        }

        /* Link kembali */
        .back-link{
            margin-top:20px;
            font-size:18px;
            font-style:italic;
        }

        .back-link a{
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

        /* Responsive */
        @media(max-width:950px){
            .login-box{
                width:90%;
                height:auto;
                padding:50px 20px;
            }

            .content{
                width:100%;
            }
        }
    </style>
</head>

<body>

    <!-- Background -->
    <div class="background"></div>
    <div class="overlay"></div>

    <!-- Login Box -->
    <div class="login-box">
        <div class="content">

            <!-- Logo (klik untuk kembali ke login user) -->
            <a href="/" class="logo-link">
                <img src="{{ asset('images/logonitelog.png') }}" alt="NiteLog Logo">
            </a>

            <!-- Subtitle -->
            <div class="subtitle">
                Admin Control Panel
            </div>

            <!-- Error Message -->
            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Login Admin -->
            <form method="POST" action="/admin-login">
                @csrf

                <!-- Username -->
                <div class="label">
                    Username
                </div>

                <input
                    type="text"
                    name="username"
                    class="input-box"
                    required
                >

                <!-- Password -->
                <div class="label">
                    Password
                </div>

                <input
                    type="password"
                    name="password"
                    class="input-box"
                    required
                >

                <!-- Button -->
                <button type="submit" class="btn">
                    Login
                </button>
            </form>
        </div>
    </div>

</body>
</html>