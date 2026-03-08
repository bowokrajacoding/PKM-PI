<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\OutgoingLetterController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\AccountController;

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| AUTH + VERIFIED
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Arsip Digital
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/{id}', [ArsipController::class, 'show'])->name('arsip.show');
    Route::post('/arsip/{letter}/upload-scan', [ArsipController::class, 'uploadScan'])->name('arsip.uploadScan');

    Route::delete('/arsip/{letter}/delete-scan', [ArsipController::class, 'deleteScan'])->name('arsip.deleteScan');
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Surat Masuk
    Route::resource('letters', LetterController::class);
    Route::get('/letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');

    // Surat Keluar
    Route::resource('suratkeluar', OutgoingLetterController::class);

    // Custom Route: pilih jenis surat keluar
    Route::get('/suratkeluar/create/type/{type}', 
        [OutgoingLetterController::class, 'createByType'])
        ->name('suratkeluar.createByType');

    // Download PDF
    Route::get('/suratkeluar/{id}/download',
        [OutgoingLetterController::class, 'download'])
        ->name('suratkeluar.download');
});

/*
|--------------------------------------------------------------------------
| PIMPINAN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pimpinan'])->group(function () {
    // Kelola Akun Admin
    Route::resource('admin/accounts', AccountController::class)->names('admin.accounts');
});

require __DIR__.'/auth.php';
