<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\ResetRequest;

class AuthController extends Controller
{
    // =========================
    // HALAMAN LOGIN
    // =========================
    public function showLogin()
    {
        return view('auth.login');
    }

    // =========================
    // HALAMAN SIGNUP
    // =========================
    public function showSignup()
    {
        return view('auth.signup');
    }

    // =========================
    // PROSES SIGNUP
    // =========================
    public function signup(Request $request)
    {
        User::create([

            'nama'     => $request->nama,
            'nrp'      => $request->nrp,
            'pangkat'  => $request->pangkat,
            'jabatan'  => $request->jabatan,
            'password' => Hash::make($request->password),

        ]);

        return redirect('/')
            ->with('success', 'Akun berhasil dibuat');
    }

    // =========================
    // LOGIN USER
    // =========================
    public function login(Request $request)
    {
        $user = User::where('nrp', $request->nrp)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Auth::login($user);

            return redirect('/dashboard');
        }

        return back()->with(
            'error',
            'NRP atau password salah'
        );
    }

    // =========================
    // LOGOUT USER
    // =========================
    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }

    // =========================
    // HALAMAN GANTI PASSWORD
    // =========================
    public function showChangePassword()
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        return view('ganti-sandi');
    }

    // =========================
    // PROSES GANTI PASSWORD
    // =========================
    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6',
        ]);

        $user = User::find(Auth::id());

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/ganti-sandi')
            ->with(
                'success',
                'Password berhasil diperbarui'
            );
    }

    // =========================
    // KIRIM RESET PASSWORD
    // =========================
    public function kirimReset(Request $request)
    {
        // validasi
        $request->validate([
            'nrp' => 'required'
        ]);

        // cari user berdasarkan nrp
        $user = User::where('nrp', $request->nrp)->first();

        // kalau user tidak ada
        if (!$user) {

            return redirect('/')
                ->with(
                    'error',
                    'NRP tidak ditemukan'
                );
        }

        // cek apakah sudah request
        $cek = ResetRequest::where('nrp', $user->nrp)
            ->where('status', 'Belum reset')
            ->first();

        // kalau sudah pernah request
        if ($cek) {

            return redirect('/')
                ->with(
                    'error',
                    'Permintaan reset sudah dikirim'
                );
        }

        // simpan request reset
        ResetRequest::create([

            'user_id'  => $user->id,
            'nama'     => $user->nama,
            'nrp'      => $user->nrp,
            'jabatan'  => $user->jabatan,
            'status'   => 'Belum reset',

        ]);

        // sukses
        return redirect('/')
            ->with(
                'success',
                'Permintaan reset berhasil dikirim'
            );
    }
}