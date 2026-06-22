<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - NiteLog</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#b3b3b3;
    display:flex;
    min-height:100vh;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:270px;
    min-height:100vh;
    background:#47474f;
    border-radius:0 0 40px 0;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:20px 22px;
    color:white;
}

.logo{
    width:180px;
    margin:20px auto 60px auto;
    display:flex;
    justify-content:center;
    align-items:center;
}

.logo img{
    width:100%;
    display:block;
}

.menu{
    flex:1;
}

.menu a{
    display:flex;
    align-items:center;
    gap:18px;
    color:white;
    text-decoration:none;
    font-size:22px;
    font-weight:700;
    margin-bottom:35px;
    transition:0.3s;
}

.menu a.active{
    color:#ff1d25;
}

.menu a:hover{
    transform:translateX(6px);
}

.menu-icon{
    width:34px;
    height:34px;
    object-fit:contain;
    transition:0.3s;
}

.menu a:hover .menu-icon{
    transform:scale(1.1);
}

/* ================= LOGOUT ================= */

.logout-form{
    margin-top:40px;
}

.logout-btn{
    width:100%;
    height:44px;
    border:none;
    border-radius:25px;
    background:#ff1d25;
    color:white;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

.logout-btn:hover{
    transform:scale(1.03);
    background:#ff3038;
}

/* ================= CONTENT ================= */

.content{
    flex:1;
    padding:25px 30px;
    display:flex;
    flex-direction:column;
}

/* ================= HEADER ================= */

.header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:30px;
}

.title{
    font-size:72px;
    font-weight:900;
    font-style:italic;
    color:white;
    line-height:1;
}

.subtitle{
    font-size:22px;
    font-weight:700;
    color:white;
    margin-top:8px;
}

/* ================= BELL ICON ================= */

.bell-icon{
    width:42px;
    height:42px;
    object-fit:contain;
    cursor:pointer;
    transition:0.3s;
}

.bell-icon:hover{
    transform:scale(1.1) rotate(8deg);
}

/* ================= SUMMARY ================= */

.summary{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:35px;
    margin-bottom:35px;
}

.summary-card{
    background:#47474f;
    color:white;
    border-radius:20px;
    padding:16px 20px;
    font-size:28px;
    text-align:center;
    font-weight:500;
}

/* ================= STATISTIC CARDS ================= */

.stats{
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:32px;
}

.stat-card{
    background:#47474f;
    color:white;
    border-radius:28px;
    padding:15px;
    text-align:center;
    min-height:220px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.18);
}

.stat-title{
    font-size:28px;
    font-weight:900;
}

.stat-number{
    font-size:150px;
    font-weight:300;
    line-height:1;
}

.stat-label{
    font-size:20px;
}

/* ================= FOOTER ================= */

.footer{
    margin-top:auto;
    padding-top:30px;
    text-align:center;
    font-size:18px;
    color:#222;
}

/* ================= RESPONSIVE ================= */

@media(max-width:1400px){

    .stats{
        grid-template-columns:repeat(2, 1fr);
    }

    .summary{
        grid-template-columns:1fr;
    }

    .title{
        font-size:70px;
    }
}

</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

    <div>

        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('images/logonitelog.png') }}">
        </div>

        <!-- Menu -->
        <div class="menu">

            <a href="/admin/dashboard" class="active">
                <img src="{{ asset('images/home.png') }}" class="menu-icon">
                Dashboard
            </a>

            <a href="/admin/rekap-absensi">
                <img src="{{ asset('images/rekap.png') }}" class="menu-icon">
                Rekap Absensi
            </a>

           <a href="/admin/belum-absen">
                <img src="{{ asset('images/eye.png') }}" class="menu-icon">
                Belum Absen
            </a>

        </div>

    </div>

    <!-- Logout -->
    <form action="/admin-logout" method="POST" class="logout-form">

        @csrf

        <button type="submit" class="logout-btn">
            Logout
        </button>

    </form>

</div>

<!-- ================= CONTENT ================= -->

<div class="content">

    <!-- Header -->
    <div class="header">

        <div>

            <div class="title">
                Dashboard
            </div>

            <div class="subtitle">
                Haloo, MinTIK
            </div>

        </div>

        <!-- Bell -->
        <a href="/admin/reset-password">

            <img
                src="{{ asset('images/bell.png') }}"
                class="bell-icon"
            >

        </a>

    </div>

    <!-- Summary -->
    <div class="summary">

        <div class="summary-card">
            Jumlah : {{ $jumlahAnggota }} Anggota
        </div>

        <div class="summary-card">
            Hadir : {{ $totalHadir }} Anggota
        </div>

        <div class="summary-card">
            Kurang : {{ $totalKurang }} Anggota
        </div>

    </div>

    <!-- Statistic -->
    <div class="stats">

        <div class="stat-card">
            <div class="stat-title">Dinas</div>
            <div class="stat-number">{{ $dinas }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Lepas Dinas</div>
            <div class="stat-number">{{ $lepasDinas }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Cuti</div>
            <div class="stat-number">{{ $cuti }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Sakit</div>
            <div class="stat-number">{{ $sakit }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Izin</div>
            <div class="stat-number">{{ $izin }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Terlambat</div>
            <div class="stat-number">{{ $terlambat }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">DIK</div>
            <div class="stat-number">{{ $dik }}</div>
            <div class="stat-label">Anggota</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Hamil</div>
            <div class="stat-number">{{ $hamil }}</div>
            <div class="stat-label">Anggota</div>
        </div>

    </div>

    <!-- Footer -->
    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</div>

</body>
</html>