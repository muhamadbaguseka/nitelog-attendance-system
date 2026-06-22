<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\ResetRequest;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // =========================
    // HALAMAN LOGIN ADMIN
    // =========================
    public function showLogin()
    {
        return view('admin.login');
    }

    // =========================
    // PROSES LOGIN ADMIN
    // =========================
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Username dan password admin
        if ($username === 'admin' && $password === 'admin123') {

            Session::put('is_admin', true);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau password salah');
    }

    // =========================
    // DASHBOARD ADMIN
    // =========================
    public function dashboard()
    {
        $today = date('Y-m-d');

        // Jumlah anggota tetap
        $jumlahAnggota = 77;

        // Total hadir
        $totalHadir = Absensi::where('tanggal', $today)
            ->where('status', 'Hadir')
            ->count();

        // Total kurang
        $totalKurang = $jumlahAnggota - $totalHadir;

        // Statistik kategori
        $dinas = Absensi::where('tanggal', $today)
            ->where('status', 'Dinas')
            ->count();

        $lepasDinas = Absensi::where('tanggal', $today)
            ->where('status', 'Lepas Dinas')
            ->count();

        $cuti = Absensi::where('tanggal', $today)
            ->where('status', 'Cuti')
            ->count();

        $sakit = Absensi::where('tanggal', $today)
            ->where('status', 'Sakit')
            ->count();

        $izin = Absensi::where('tanggal', $today)
            ->where('status', 'Izin')
            ->count();

        $dik = Absensi::where('tanggal', $today)
            ->where('status', 'DIK')
            ->count();

        $hamil = Absensi::where('tanggal', $today)
            ->where('status', 'Hamil')
            ->count();

        // Terlambat
        $terlambat = Absensi::where('tanggal', $today)
            ->where('keterangan', 'Terlambat')
            ->count();

        return view('admin.dashboard', compact(
            'jumlahAnggota',
            'totalHadir',
            'totalKurang',
            'dinas',
            'lepasDinas',
            'cuti',
            'sakit',
            'izin',
            'terlambat',
            'dik',
            'hamil'
        ));
    }

    // =========================
    // HALAMAN RESET PASSWORD
    // =========================
    public function resetPasswordPage()
    {
        $data = ResetRequest::where(
            'status',
            'Belum reset'
        )
        ->latest()
        ->get();

        return view(
            'admin.reset-password',
            compact('data')
        );
    }

    // =========================
    // PROSES RESET PASSWORD
    // =========================
    public function processReset(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:4'
        ]);

        // Cari data request reset
        $reset = ResetRequest::findOrFail($id);

        // Cari user
        $user = User::findOrFail($reset->user_id);

        // Ganti password user
        $user->password = Hash::make($request->password);
        $user->save();

        // Update status reset
        $reset->status = 'Sudah reset';
        $reset->save();

        return back()->with('success', 'Password berhasil direset');
    }

    // =========================
    // REKAP ABSENSI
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

            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->paginate(20);

        return view(
            'admin.rekap-absensi',
            compact('data')
        );
    }


    // =========================
    // CETAK PDF
    // =========================
    public function cetakPdf()
    {
        $today = date('Y-m-d');

        $jumlahAnggota = 77;

        $hadir = Absensi::where('tanggal', $today)
            ->where('status', 'Hadir')
            ->count();

        $dinas = Absensi::where('tanggal', $today)
            ->where('status', 'Dinas')
            ->count();

        $lepasDinas = Absensi::where('tanggal', $today)
            ->where('status', 'Lepas Dinas')
            ->count();

        $cuti = Absensi::where('tanggal', $today)
            ->where('status', 'Cuti')
            ->count();

        $sakit = Absensi::where('tanggal', $today)
            ->where('status', 'Sakit')
            ->count();

        $izin = Absensi::where('tanggal', $today)
            ->where('status', 'Izin')
            ->count();

        $dik = Absensi::where('tanggal', $today)
            ->where('status', 'DIK')
            ->count();

        $hamil = Absensi::where('tanggal', $today)
            ->where('status', 'Hamil')
            ->count();

        $terlambat = Absensi::where('tanggal', $today)
            ->where('keterangan', 'Terlambat')
            ->count();

        $pdf = Pdf::loadView(
            'admin.pdf-laporan',
            compact(
                'today',
                'jumlahAnggota',
                'hadir',
                'dinas',
                'lepasDinas',
                'cuti',
                'sakit',
                'izin',
                'terlambat',
                'dik',
                'hamil'
            )
        );

        return $pdf->download(
            'rekap-absensi.pdf'
        );
    }

    // =========================
    // LOGOUT ADMIN
    // =========================
    public function logout()
    {
        Session::forget('is_admin');

        return redirect('/admin-login');
    }

    // =========================
    // HALAMAN BELUM ABSEN
    // =========================
    public function belumAbsen()
    {
        $today = date('Y-m-d');

        $totalPersonel = 77;

        $sudahAbsen = Absensi::whereDate('tanggal', $today)
            ->count();

        $belumAbsen = $totalPersonel - $sudahAbsen;

        $data = User::whereDoesntHave('absensi', function ($q) use ($today) {
                $q->whereDate('tanggal', $today);
            })
            ->orderBy('nrp', 'asc')
            ->paginate(20);

        return view(
            'admin.belum-absen',
            compact(
                'data',
                'totalPersonel',
                'sudahAbsen',
                'belumAbsen'
            )
        );
    }

    // =========================
    // UPDATE ABSENSI MANUAL
    // =========================
    public function updateBelumAbsen(Request $request, $id)
    {
        // Cek apakah user sudah memiliki absensi hari ini
        $cek = Absensi::where('user_id', $id)
            ->whereDate('tanggal', date('Y-m-d'))
            ->first();

        if ($cek) {

            return back()->with(
                'error',
                'User sudah memiliki absensi hari ini'
            );

        }

        // Simpan absensi manual oleh admin
        Absensi::create([
            'user_id'    => $id,
            'tanggal'    => date('Y-m-d'),
            'jam_masuk'  => date('H:i:s'),
            'status'     => $request->status,
            'keterangan' => 'Diinput Admin',
        ]);

        return back()->with(
            'success',
            'Absensi berhasil diperbarui'
        );
    }
}
