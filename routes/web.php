<?php

use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\DisplayController;

use Illuminate\Support\Facades\Route;

// Publik (TV Display)
Route::get('/display', [DisplayController::class, 'index'])->name('display');
Route::get('/display/slides', [DisplayController::class, 'slides'])->name('display.slides');
Route::get('/display/state', [DisplayController::class, 'state'])->name('display.state');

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

Route::get('/', function () {
    return view('welcome');
});
