<?php

use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke /display (TV) atau bisa ke /login
Route::get('/', function () {
    return redirect()->route('display');
});

// Publik (TV Display - tanpa login)
Route::get('/display', [DisplayController::class, 'index'])->name('display');
Route::get('/display/slides', [DisplayController::class, 'slides'])->name('display.slides');
Route::get('/display/state', [DisplayController::class, 'state'])->name('display.state');

// Redirect otomatis setelah login sesuai role
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.slides.index')
        : redirect()->route('operator.dashboard');
})->middleware(['auth'])->name('dashboard');

// Area Admin / Prakom
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.slides.index'))->name('dashboard');

    Route::resource('slides', SlideController::class)->except(['show']);
    Route::patch('slides/{slide}/toggle', [SlideController::class, 'toggle'])->name('slides.toggle');
    Route::patch('slides/{slide}/up', [SlideController::class, 'moveUp'])->name('slides.up');
    Route::patch('slides/{slide}/down', [SlideController::class, 'moveDown'])->name('slides.down');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// Area Operator (sementara placeholder untuk Tahap 4)
Route::middleware(['auth', 'role:admin,operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/', function () {
        return 'Halo Operator! Halaman antrian akan dibangun di Tahap 4.';
    })->name('dashboard');
});

// Profile bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
