<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Absensi</title>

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
}

.logo img{
    width:100%;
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
}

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
}

/* ================= CONTENT ================= */

.content{
    flex:1;
    padding:25px 30px;
    display:flex;
    flex-direction:column;
}

/* ================= HEADER ================= */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.title{
    font-size:72px;
    font-weight:900;
    font-style:italic;
    color:white;
}

/* ================= SEARCH ================= */

.search-box{
    display:flex;
    align-items:center;
    gap:15px;
}

.search-form{
    display:flex;
    align-items:center;
    background:#47474f;
    border-radius:40px;
    padding:0 20px;
    width:430px;
    height:52px;
}

.search-input{
    flex:1;
    border:none;
    background:transparent;
    outline:none;
    color:white;
    font-size:18px;
}

.search-input::placeholder{
    color:white;
}

.search-btn{
    background:none;
    border:none;
    cursor:pointer;
}

.search-btn img{
    width:30px;
}

.print-btn img{
    width:40px;
}

/* ================= TABLE ================= */

.table-box{
    background:#47474f;
    border-radius:40px;
    padding:35px;
    flex:1;
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

th{
    padding-bottom:20px;
    font-size:20px;
    border-bottom:1px solid rgba(255,255,255,0.4);
}

td{
    padding:20px 10px;
    text-align:center;
    font-size:18px;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

/* ================= PAGINATION ================= */

.pagination{
    margin-top:20px;
}

.pagination nav{
    display:flex;
    justify-content:center;
}

/* ================= FOOTER ================= */

.footer{
    margin-top:auto;
    padding-top:30px;
    text-align:center;
    font-size:18px;
    color:#222;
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

            <a href="/admin/dashboard">
                <img src="{{ asset('images/home.png') }}" class="menu-icon">
                Dashboard
            </a>

            <a href="/admin/rekap-absensi" class="active">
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

    <!-- TOP -->
    <div class="topbar">

        <div class="title">
            Rekap Absensi
        </div>

        <div class="search-box">

            <!-- SEARCH -->
            <form method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari berdasarkan Nama/ Tanggal/ Status"
                    value="{{ request('search') }}"
                >

                <button class="search-btn">
                    <img src="{{ asset('images/search.png') }}">
                </button>

            </form>

            <!-- PRINT -->
            <a href="/admin/cetak-pdf" class="print-btn" target="_blank">
                <img src="{{ asset('images/print.png') }}">
            </a>

        </div>

    </div>

    <!-- TABLE -->
    <div class="table-box">

        <table>

            <tr>
                <th>NRP</th>
                <th>JABATAN</th>
                <th>NAMA</th>
                <th>TANGGAL</th>
                <th>STATUS</th>
                <th>JAM</th>
            </tr>

            @foreach($data as $item)

            <tr>

                <td>
                    {{ $item->user->nrp ?? '-' }}
                </td>

                <td>
                    {{ $item->user->jabatan ?? '-' }}
                </td>

                <td>
                    {{ $item->user->nama ?? '-' }}
                </td>

                <td>
                    {{ date('d M Y', strtotime($item->tanggal)) }}
                </td>

                <td>
                    {{ $item->status }}
                </td>

                <td>
                    {{ $item->jam_masuk }}
                </td>

            </tr>

            @endforeach

        </table>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $data->links() }}
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</div>

</body>
</html>