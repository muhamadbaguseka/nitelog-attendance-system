<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi</title>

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

        .logo img{
            width:120px;
            transition:0.3s;
            cursor:pointer;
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
            font-style:italic;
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

        /* CONTENT */

        .container{
            width:100%;
            padding:10px 80px;
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .title{
            font-size:70px;
            font-weight:900;
            font-style:italic;
            line-height:1;
        }

        .subtitle{
            color:#ff1d25;
            font-size:28px;
            font-style:italic;
            margin-top:8px;
        }

        /* FILTER */

        .filter select{
            width:280px;
            height:58px;
            border-radius:40px;
            border:2px solid rgba(255,255,255,0.8);
            background:rgba(255,255,255,0.08);
            color:white;
            padding:0 25px;
            font-size:20px;
            font-style:italic;
            outline:none;
            appearance:none;
            cursor:pointer;
        }

        .filter option{
            background:#222;
            color:white;
        }

        /* TABLE BOX */

        .table-box{
            width:100%;
            height:640px;
            margin-top:18px;
            border-radius:45px;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(12px);
            padding:30px 20px;
            overflow-y:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            text-align:center;
        }

        th{
            font-size:34px;
            font-style:italic;
            padding-bottom:20px;
            border-right:1px solid rgba(255,255,255,0.5);
        }

        th:last-child{
            border-right:none;
        }

        td{
            padding:22px 10px;
            font-size:22px;
            color:#eee;
            border-right:1px solid rgba(255,255,255,0.35);
            border-top:1px solid rgba(255,255,255,0.15);
        }

        td:last-child{
            border-right:none;
        }

        /* STATUS */

        .status{
            padding:8px 20px;
            border-radius:30px;
            font-size:18px;
            font-weight:bold;
            display:inline-block;
        }

        .hadir{
            background:#16a34a;
        }

        .izin{
            background:#eab308;
            color:black;
        }

        .sakit{
            background:#3b82f6;
        }

        .cuti{
            background:#9333ea;
        }

        .terlambat{
            background:#ef4444;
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

        /* SCROLLBAR */

        .table-box::-webkit-scrollbar{
            width:8px;
        }

        .table-box::-webkit-scrollbar-thumb{
            background:#ff1d25;
            border-radius:20px;
        }

    </style>

</head>

<body>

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

        <div class="top">

            <div>
                <div class="title">
                    Riwayat Absensi
                </div>

                <div class="subtitle">
                    Data kehadiran pribadi Anda
                </div>
            </div>

            <div class="filter">

                <form method="GET">

                    <select name="filter" onchange="this.form.submit()">

                        <option value="semua"
                         {{ request('filter', 'semua') == 'semua' ? 'selected' : '' }}>
                         Semua Data
                         </option>

                        <option value="minggu"
                            {{ request('filter') == 'minggu' ? 'selected' : '' }}>
                            1 Minggu Terakhir
                        </option>

                        <option value="bulan"
                            {{ request('filter') == 'bulan' ? 'selected' : '' }}>
                            1 Bulan Terakhir
                        </option>

                     </select>

                </form>

            </div>

        </div>
        
        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Absen</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}
                        </td>

                        <td>

                           <span class="status 
                            @if($item->status == 'Hadir') hadir
                            @elseif($item->status == 'Izin') izin
                            @elseif($item->status == 'Sakit') sakit
                            @elseif($item->status == 'Cuti') cuti
                            @elseif($item->status == 'Terlambat') terlambat
                            @endif
                            ">
                                {{ $item->status }}
                            </span>

                        </td>

                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4">
                            Belum ada data absensi
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">
        NiteLog | Sistem Informasi Absensi Malam
    </div>

</body>
</html>