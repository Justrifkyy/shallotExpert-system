<?php

use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\NilaiCfController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\InfoPenyakitController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Support\Facades\Route;

/*
| Rute publik (petani, tanpa login)
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/info-penyakit', [InfoPenyakitController::class, 'index'])->name('info.penyakit');

Route::get('/konsultasi', [KonsultasiController::class, 'create'])->name('konsultasi.create');
Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store');
Route::get('/konsultasi/{token}', [KonsultasiController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{32}')
    ->name('konsultasi.show');

/*
| Login admin. Nama rute 'login' dipakai Laravel untuk redirect tamu.
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');

/*
| Panel admin (wajib login)
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureIsAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('penyakit', PenyakitController::class)->except(['show']);
    Route::resource('gejala', GejalaController::class)->except(['show']);
    Route::post('aturan/aktifkan-semua', [AturanController::class, 'aktifkanSemua'])->name('aturan.aktifkan-semua');
    Route::post('aturan/reset-default', [AturanController::class, 'resetDefault'])->name('aturan.reset-default');
    Route::patch('aturan/{aturan}/toggle', [AturanController::class, 'toggle'])->name('aturan.toggle');
    Route::patch('aturan/{aturan}/bobot', [AturanController::class, 'updateBobot'])->name('aturan.bobot');
    Route::resource('aturan', AturanController::class)->except(['show']);
    Route::resource('nilai-cf', NilaiCfController::class)
        ->parameters(['nilai-cf' => 'gejala'])
        ->except(['show']);
});
