<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Harian Absensi</title>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
            color:#000;
            margin:30px;
            line-height:1.6;
        }

        .header{
            margin-bottom:20px;
        }

        .logo{
            width:85px;
        }

        .judul{
            font-size:18pt;
            font-weight:bold;
            text-align:center;
        }

        .subjudul{
            font-size:14pt;
            font-weight:bold;
            text-align:center;
            margin-top:5px;
        }

        .garis{
            border-bottom:2px solid #000;
            margin-top:15px;
            margin-bottom:25px;
        }

        .isi{
            text-align:justify;
        }

        .info{
            margin-top:15px;
            margin-bottom:20px;
            margin-left:25px;
        }

        .info td{
            padding:3px 5px;
        }

        .rekap-title{
            margin-top:20px;
            margin-bottom:10px;
            font-weight:bold;
        }

        .rekap{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        .rekap th{
            border:1px solid #000;
            padding:8px;
            background:#e5e5e5;
            text-align:center;
        }

        .rekap td{
            border:1px solid #000;
            padding:8px;
        }

        .center{
            text-align:center;
        }

        .penutup{
            margin-top:20px;
            text-align:justify;
        }

        .ttd{
            margin-top:50px;
            text-align:right;
        }

    </style>

</head>
<body>

    <!-- HEADER -->

    <div class="header">

        <table width="100%" border="0">

            <tr>

                <td width="15%" align="center">

                    <img
                        src="{{ public_path('images/dasboardlogo.png') }}"
                        class="logo"
                    >

                </td>

                <td width="85%">

                    <div class="judul">
                        LAPORAN HARIAN ABSENSI
                    </div>

                    <div class="subjudul">
                        BID TIK POLDA JAWA TIMUR
                    </div>

                </td>

            </tr>

        </table>

    </div>

    <div class="garis"></div>

    <!-- PEMBUKAAN -->

    <div class="isi">

        Mohon izin Komandan,

        <br><br>

        Melalui sistem <b>NiteLog (Night Attendance Log)</b>,
        dengan hormat melaporkan rekap absensi personel
        Bidang Teknologi Informasi dan Komunikasi Polda Jawa Timur
        pada:

    </div>

    <!-- INFORMASI -->

    <div class="info">

        <table>

            <tr>
                <td width="100">Hari</td>
                <td width="10">:</td>
                <td>{{ date('l', strtotime($today)) }}</td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ date('d F Y', strtotime($today)) }}</td>
            </tr>

            <tr>
                <td>Pukul</td>
                <td>:</td>
                <td>{{ date('H:i') }} WIB</td>
            </tr>

            <tr>
                <td>Jumlah Personel</td>
                <td>:</td>
                <td>{{ $jumlahAnggota }} Personel</td>
            </tr>

        </table>

    </div>

    <!-- PARAGRAF -->

    <div class="isi">

        Berdasarkan data yang telah masuk melalui sistem NiteLog,
        berikut disampaikan rekapitulasi kehadiran personel
        sebagai bahan monitoring dan pengawasan kehadiran
        personel pada hari ini.

    </div>

    <div class="rekap-title">
        Rekapitulasi Kehadiran Personel:
    </div>

    <!-- TABEL -->

    <table class="rekap">

        <thead>

            <tr>
                <th width="10%">No</th>
                <th width="65%">Kategori</th>
                <th width="25%">Jumlah</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td class="center">1</td>
                <td>Hadir</td>
                <td class="center">{{ $hadir }} Pers</td>
            </tr>

            <tr>
                <td class="center">2</td>
                <td>Dinas</td>
                <td class="center">{{ $dinas }} Pers</td>
            </tr>

            <tr>
                <td class="center">3</td>
                <td>Lepas Dinas</td>
                <td class="center">{{ $lepasDinas }} Pers</td>
            </tr>

            <tr>
                <td class="center">4</td>
                <td>Cuti</td>
                <td class="center">{{ $cuti }} Pers</td>
            </tr>

            <tr>
                <td class="center">5</td>
                <td>Sakit</td>
                <td class="center">{{ $sakit }} Pers</td>
            </tr>

            <tr>
                <td class="center">6</td>
                <td>Izin</td>
                <td class="center">{{ $izin }} Pers</td>
            </tr>

            <tr>
                <td class="center">7</td>
                <td>Terlambat</td>
                <td class="center">{{ $terlambat }} Pers</td>
            </tr>

            <tr>
                <td class="center">8</td>
                <td>DIK</td>
                <td class="center">{{ $dik }} Pers</td>
            </tr>

            <tr>
                <td class="center">9</td>
                <td>Hamil</td>
                <td class="center">{{ $hamil }} Pers</td>
            </tr>

            <tr>
                <td class="center">10</td>
                <td>Belum Absen</td>
                <td class="center">
                    {{ $jumlahAnggota - ($hadir+$dinas+$lepasDinas+$cuti+$sakit+$izin+$dik+$hamil) }}
                    Pers
                </td>
            </tr>

        </tbody>

    </table>

    <!-- PENUTUP -->

    <div class="penutup">

        Demikian laporan harian absensi personel Bid TIK
        Polda Jawa Timur disampaikan sebagai bahan monitoring
        dan evaluasi pimpinan. Atas perhatian dan arahannya
        diucapkan terima kasih.

    </div>

    <!-- TANDA TANGAN -->

    <div class="ttd">

        Surabaya,
        {{ date('d F Y') }}

        <br><br><br><br>

        <strong>ADMIN NITELOG</strong>

    </div>

</body>
</html>