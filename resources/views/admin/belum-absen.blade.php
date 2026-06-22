<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Belum Absen</title>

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
    transition:.3s;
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

.title{
    font-size:72px;
    font-weight:900;
    font-style:italic;
    color:white;
    margin-bottom:25px;
}

/* ================= SUMMARY ================= */

.summary{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    margin-bottom:25px;
}

.summary-card{
    background:#47474f;
    color:white;
    border-radius:20px;
    padding:18px;
    text-align:center;
    font-size:24px;
    font-weight:700;
}

/* ================= ALERT ================= */

.alert-success{
    background:#16a34a;
    color:white;
    padding:15px;
    border-radius:15px;
    margin-bottom:20px;
}

.alert-error{
    background:#dc2626;
    color:white;
    padding:15px;
    border-radius:15px;
    margin-bottom:20px;
}

/* ================= TABLE ================= */

.table-box{
    background:#47474f;
    border-radius:35px;
    padding:30px;
    flex:1;
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

th{
    padding-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,.3);
    font-size:19px;
}

td{
    padding:18px 10px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.08);
    font-size:17px;
}

.status-select{
    width:170px;
    height:42px;
    border:none;
    border-radius:12px;
    padding:0 12px;
    outline:none;
}

.save-btn{
    border:none;
    background:#ff1d25;
    color:white;
    padding:10px 20px;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
}

.save-btn:hover{
    opacity:.9;
}

/* ================= EMPTY ================= */

.empty-box{
    text-align:center;
    color:white;
    padding:80px 20px;
}

.empty-box h2{
    font-size:42px;
    margin-bottom:10px;
}

.empty-box p{
    font-size:20px;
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
    padding-top:25px;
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

        <div class="logo">
            <img src="{{ asset('images/logonitelog.png') }}">
        </div>

        <div class="menu">

            <a href="/admin/dashboard">
                <img src="{{ asset('images/home.png') }}" class="menu-icon">
                Dashboard
            </a>

            <a href="/admin/rekap-absensi">
                <img src="{{ asset('images/rekap.png') }}" class="menu-icon">
                Rekap Absensi
            </a>

            <a href="/admin/belum-absen" class="active">
                <img src="{{ asset('images/eye.png') }}" class="menu-icon">
                Belum Absen
            </a>

        </div>

    </div>

    <form action="/admin-logout" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>

</div>

<!-- ================= CONTENT ================= -->

<div class="content">

    <div class="title">
        Belum Absen
    </div>

    <!-- SUMMARY -->

    <div class="summary">

        <div class="summary-card">
            Total : {{ $totalPersonel }} Personel
        </div>

        <div class="summary-card">
            Sudah Absen : {{ $sudahAbsen }}
        </div>

        <div class="summary-card">
            Belum Absen : {{ $belumAbsen }}
        </div>

    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- TABLE -->

    <div class="table-box">

        @if($data->count() > 0)

        <table>

            <tr>
                <th>NRP</th>
                <th>JABATAN</th>
                <th>NAMA</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>

            @foreach($data as $user)

            <tr>

                <td>{{ $user->nrp }}</td>

                <td>{{ $user->jabatan }}</td>

                <td>{{ $user->nama }}</td>

                <td>

                    <form action="/admin/belum-absen/{{ $user->id }}" method="POST">

                        @csrf

                        <select
                            name="status"
                            class="status-select"
                        >
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Dinas">Dinas</option>
                            <option value="Lepas Dinas">Lepas Dinas</option>
                            <option value="Cuti">Cuti</option>
                            <option value="DIK">DIK</option>
                            <option value="Hamil">Hamil</option>
                        </select>

                </td>

                <td>

                        <button
                            type="submit"
                            class="save-btn"
                        >
                            Simpan
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

        <div class="pagination">
            {{ $data->links() }}
        </div>

        @else

        <div class="empty-box">
            <h2>✅ Semua Personel Sudah Absen</h2>
            <p>Tidak ada anggota yang perlu diperbarui hari ini.</p>
        </div>

        @endif

    </div>

    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</div>

</body>
</html>