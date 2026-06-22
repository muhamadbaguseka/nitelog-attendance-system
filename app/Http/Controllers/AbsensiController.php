<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;


class AbsensiController extends Controller
{
    // =========================
    // PROSES ABSEN
    // =========================
    public function absen(Request $request)
    {
        $user = Auth::user();

        // tanggal hari ini
        $today = Carbon::today()->format('Y-m-d');

        // waktu sekarang
        $jamSekarang = Carbon::now();

        // cek sudah absen atau belum
        $cek = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        if ($cek) {
            return back()->with(
                'error',
                'Anda sudah melakukan absensi malam ini'
            );
        }

        // batas tepat waktu jam 07:00
        $batasWaktu = Carbon::today()->setTime(7, 0, 0);

        // keterangan otomatis
        $keterangan = $jamSekarang->lte($batasWaktu)
            ? 'Tepat Waktu'
            : 'Terlambat';

        // simpan absensi
        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $today,
            'jam_masuk' => $jamSekarang->format('H:i:s'),
            'status' => $request->status ?? 'Hadir',
            'keterangan' => $keterangan,
        ]);

        return redirect('/riwayat')
            ->with('success', 'Absensi berhasil disimpan.');
    }

    // =========================
    // HALAMAN RIWAYAT
    // =========================
   public function riwayat(Request $request)
    {
        $filter = $request->filter;

        $query = Absensi::where('user_id', Auth::id());

        // Filter 7 hari terakhir
        if ($filter == 'minggu') {

            $query->where(
                'tanggal',
                '>=',
                date('Y-m-d', strtotime('-7 days'))
            );

        }

        // Filter 30 hari terakhir
        elseif ($filter == 'bulan') {

            $query->where(
                'tanggal',
                '>=',
                date('Y-m-d', strtotime('-30 days'))
            );

        }

        // Jika "semua", tidak perlu filter

        $data = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        return view(
            'riwayat',
            compact('data')
        );
    }

    // =========================
    // REKAP ABSENSI ADMIN
    // =========================
    public function rekapAbsensi(Request $request)
    {
        $search = $request->search;

        $data = Absensi::with('user')

            ->when($search, function ($query) use ($search) {

                $query->whereHas('user', function ($q) use ($search) {

                    $q->where('nama', 'like', '%' . $search . '%');

                })

                ->orWhere('tanggal', 'like', '%' . $search . '%')

                ->orWhere('status', 'like', '%' . $search . '%');
            })

            ->latest()
            ->paginate(20);

            return view(
            'admin.rekap-absensi',
            compact('data')
        );
    }
}