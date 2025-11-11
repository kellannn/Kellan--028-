<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\InboxController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua rute aplikasi web didefinisikan di sini.
| Route default, autentikasi sederhana, serta halaman event & scan.
|
*/

// ====== LANDING & AUTH PAGES ======
Route::get('/', fn() => view('landing'))->name('landing');

Route::get('/signin', fn() => view('signin'))->name('signin');           // Halaman login (Masuk)
Route::get('/register', fn() => view('register'))->name('register');     // Halaman daftar akun
Route::get('/upload-ambil-foto', fn() => view('uploadambilfoto'))->name('uploadambilfoto'); // Upload KTP
Route::get('/camera', fn() => view('camera'))->name('camera');           // Ambil foto KTP

// ====== HOME PAGE ======
Route::get('/home', fn() => view('homepage'))->name('home');             // Beranda utama setelah login

// ====== INBOX PAGE ======
Route::get('/inbox', fn() => view('inbox'))->name('inbox');              // Kotak pesan pengguna

// ====== SCAN QR & PASSWORD FLOW ======
// Tampilan utama scan (dummy)
Route::view('/scan', 'scan')->name('scan.page');

// Pop-up password (GET)
Route::view('/scan/password', 'scan.password')->name('scan.password');

// Validasi password (POST)
Route::post('/scan/password', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'password' => ['required', 'min:6'],
    ]);

    // TODO: Ganti ke redirect /events setelah backend terhubung
    return redirect('/events')->with('ok', 'Password accepted (mock).');
})->name('scan.password.submit');

/* --- Events --- */
Route::get('/events',           [EventController::class, 'EventList'])->name('events.index');
Route::get('/events/scan/{id}', [EventController::class, 'scan'])->name('events.scan');
Route::get('/events/wait/{id}', [EventController::class, 'waiting'])->name('events.wait');
Route::get('/events/ok/{id}',   [EventController::class, 'approved'])->name('events.ok');

/* --- Optional (QR check & password popup) --- */
Route::post('/qr/check',                 [EventController::class, 'CheckQRCode'])->name('qr.check');
Route::post('/scan/password',            [EventController::class, 'ValidatePassword'])->name('scan.password.submit');


Route::get('/db-check', function () {
    try {
        \DB::select('SELECT 1 as ok');
        return 'DB OK';
    } catch (\Throwable $e) {
        return 'DB FAIL: '.$e->getMessage();
    }
});

Route::get('/maps', fn() => view('maps'))->name('maps');  
Route::get('/profile', fn() => view('profile'))->name('profile');  
Route::get('/ganti-tps', fn() => view('ganti-tps'))->name('ganti-tps');
Route::get('/terima-kasih', fn() => view('terimakasih'))->name('terimakasih');

