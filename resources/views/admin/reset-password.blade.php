<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Permintaan Reset Password</title>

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
    height:100vh;
    overflow:hidden;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:270px;
    height:100vh;
    background:#47474f;
    border-radius:0 0 40px 0;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:20px 22px;
    color:white;
    overflow:hidden;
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
    min-height:100vh;
}

.title{
    font-size:72px;
    font-weight:900;
    font-style:italic;
    color:white;
    margin-bottom:30px;
}

/* ================= TABLE ================= */
.table-box{
    background:#47474f;
    border-radius:35px;
    padding:30px;
    color:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    padding:18px 10px;
    font-size:22px;
    border-bottom:1px solid rgba(255,255,255,0.3);
}

td{
    padding:22px 10px;
    text-align:center;
    font-size:18px;
}

.action-btn{
    background:#ff1d25;
    border:none;
    color:white;
    padding:10px 25px;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.action-btn:hover{
    transform:scale(1.05);
    background:#ff3038;
}

/* ================= SUCCESS ================= */
.success{
    background:#16a34a;
    color:white;
    padding:15px;
    border-radius:15px;
    margin-bottom:20px;
}

/* ================= FOOTER ================= */
.footer{
    margin-top:auto;
    text-align:center;
    font-size:18px;
    color:#222;
    padding-bottom:10px;
}

/* ================= POPUP ================= */
.popup{
    position:fixed;
    width:100%;
    height:100vh;
    background:rgba(0,0,0,0.7);
    top:0;
    left:0;
    display:none;
    justify-content:center;
    align-items:center;
}

.popup-box{
    width:450px;
    background:#47474f;
    border-radius:30px;
    padding:35px;
    text-align:center;
    color:white;
    animation:popupShow 0.3s ease;
}

.popup-title{
    font-size:35px;
    font-weight:900;
    margin-bottom:20px;
}

.popup-input{
    width:100%;
    height:50px;
    border:none;
    border-radius:15px;
    padding:15px;
    margin-bottom:20px;
    font-size:18px;
}

.popup-submit{
    width:100%;
    height:50px;
    border:none;
    border-radius:20px;
    background:#ff1d25;
    color:white;
    font-size:20px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

.popup-submit:hover{
    background:#ff3038;
    transform:scale(1.02);
}

.close{
    margin-top:15px;
    cursor:pointer;
    color:#ff1d25;
    font-size:18px;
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

/* ================= RESPONSIVE ================= */
@media(max-width:1400px){

    .title{
        font-size:60px;
    }

    th{
        font-size:18px;
    }

    td{
        font-size:16px;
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

            <a href="/admin/dashboard">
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

    <div class="title">
        Permintaan Reset Password
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="table-box">

        <table>

            <tr>
                <th>NRP</th>
                <th>JABATAN</th>
                <th>NAMA</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>

           @forelse($data as $item)

            <tr>

                <td>{{ $item->nrp }}</td>

                <td>{{ $item->jabatan }}</td>

                <td>{{ $item->nama }}</td>

                <td>{{ $item->status }}</td>

               <td>

                    <button 
                        class="action-btn"
                        onclick="openPopup({{ $item->id }})"
                    >
                        Reset
                    </button>

                </td>

            </tr>

            @empty

                <tr>
                    <td colspan="5">
                        Tidak ada permintaan reset password
                    </td>
                </tr>

            @endforelse

        </table>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</div>

<!-- ================= POPUP ================= -->
<div class="popup" id="popup">

    <div class="popup-box">

        <div class="popup-title">
            Reset Password
        </div>

        <form id="resetForm" method="POST">

            @csrf

            <input 
                type="text"
                name="password"
                class="popup-input"
                placeholder="Masukkan password sementara"
                required
            >

            <button class="popup-submit">
                Reset Password
            </button>

        </form>

        <div class="close" onclick="closePopup()">
            Tutup
        </div>

    </div>

</div>

<script>

function openPopup(id){

    document.getElementById('popup').style.display = 'flex';

    document.getElementById('resetForm').action =
        '/admin/process-reset/' + id;
}

function closePopup(){

    document.getElementById('popup').style.display = 'none';
}

</script>

</body>
</html>