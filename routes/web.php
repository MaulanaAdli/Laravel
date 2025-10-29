<?php
use App\Http\Controllers\admin\Auth\LoginController;
use App\Http\Controllers\admin\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/',[App\Http\Controllers\Beranda::class,'index'])->name('beranda');
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth','admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/datadiri',[App\Http\Controllers\DataDiri::class,'index'])->name('datadiri');
Route::resource('aktivitas',App\Http\Controllers\AktivitasController::class)->names([
    'index' => 'aktivitas',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'show' => 'aktivitas.show',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy'

]);
Route::get('/kontak',[App\Http\Controllers\Kontak::class,'index'])->name('kontak');
Route::post('/kontak/kirim',[App\Http\Controllers\Kontak::class,'kirim'])->name('kontak.kirim');