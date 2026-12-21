<?php
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\WhatsAppController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin dan Pengurus
Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {
    // Route CRUD Anggota
    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
});

// Admin dan Bendahara
Route::middleware(['auth', 'role:admin,bendahara'])->group(function () {
    Route::resource('simpanan', SimpananController::class);
    Route::resource('angsuran', AngsuranController::class);

    // Pengingat WhatsApp untuk cicilan yang menunggak
    Route::get('/whatsapp/reminder', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp/reminder/{angsuran}', [WhatsAppController::class, 'reminder'])->name('whatsapp.reminder');
    Route::get('/whatsapp/reminder/{angsuran}/chat', [WhatsAppController::class, 'chat'])->name('whatsapp.chat');
});


// Admin, Pengurus, dan Bendahara
Route::middleware(['auth', 'role:admin,pengurus,bendahara'])->group(function () {
    Route::resource('pinjaman', PinjamanController::class)->parameters([
        'pinjaman' => 'pinjaman'
    ]);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
