<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;

// =========================
// LOGIN & REGISTER USER
// =========================
Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/signup', [AuthController::class, 'showSignup']);
Route::post('/signup', [AuthController::class, 'signup']);


// =========================
// LOGOUT USER
// =========================
Route::post('/logout', [AuthController::class, 'logout']);


// =========================
// DASHBOARD USER
// =========================
Route::get('/dashboard', function () {

    if (!Auth::check()) {
        return redirect('/');
    }

    return view('dashboard');

});


// =========================
// TENTANG
// =========================
Route::get('/tentang', function () {

    if (!Auth::check()) {
        return redirect('/');
    }

    return view('tentang');

});


// =========================
// HALAMAN ABSENSI
// =========================
Route::get('/absensi', function () {

    if (!Auth::check()) {
        return redirect('/');
    }

    return view('absensi');

});


// =========================
// ABSEN & RIWAYAT
// =========================
Route::post('/absen', [AbsensiController::class, 'absen']);
Route::get('/riwayat', [AbsensiController::class, 'riwayat']);


// =========================
// PROFILE
// =========================
Route::get('/profile', function () {

    if (!Auth::check()) {
        return redirect('/');
    }

    $user = Auth::user();

    return view('profile', compact('user'));

});


// =========================
// GANTI SANDI
// =========================
Route::get('/ganti-sandi', [AuthController::class, 'showChangePassword']);
Route::post('/ganti-sandi', [AuthController::class, 'changePassword']);


// =====================================================
// RESET PASSWORD USER
// =====================================================

// KIRIM PERMINTAAN RESET
Route::post(
    '/kirim-reset',
    [AuthController::class, 'kirimReset']
);


// =====================================================
// ADMIN LOGIN
// =====================================================

// Halaman login admin
Route::get(
    '/admin-login',
    [AdminController::class, 'showLogin']
);

// Proses login admin
Route::post(
    '/admin-login',
    [AdminController::class, 'login']
);


// =====================================================
// DASHBOARD ADMIN
// =====================================================

// Dashboard admin
Route::get(
    '/admin/dashboard',
    [AdminController::class, 'dashboard']
);


// =====================================================
// HALAMAN RESET PASSWORD ADMIN
// =====================================================

Route::get(
    '/admin/reset-password',
    [AdminController::class, 'resetPasswordPage']
);

Route::post(
    '/admin/process-reset/{id}',
    [AdminController::class, 'processReset']
);


// =====================================================
// LOGOUT ADMIN
// =====================================================

Route::post(
    '/admin-logout',
    [AdminController::class, 'logout']
);

// =====================================================
// REKAP ABSENSI ADMIN
// =====================================================

Route::get(
    '/admin/rekap-absensi',
    [AbsensiController::class, 'rekapAbsensi']
);

Route::get(
    '/admin/cetak-pdf',
    [AdminController::class, 'cetakPdf']
);

// =====================================================
// BELUM ABSEN ADMIN
// =====================================================
Route::get(
    '/admin/belum-absen',
    [AdminController::class, 'belumAbsen']
);

Route::post(
    '/admin/belum-absen/{id}',
    [AdminController::class, 'updateBelumAbsen']
);