<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketController;
use App\Http\Controllers\Admin\IndicatorController;
use App\Http\Controllers\Admin\IndicatorRelationshipController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('markets', MarketController::class)->except(['show', 'destroy']);
    Route::patch('markets/{market}/deactivate', [MarketController::class, 'deactivate'])->name('markets.deactivate');

    Route::resource('indicators', IndicatorController::class)->except(['show', 'destroy']);
    Route::patch('indicators/{indicator}/deactivate', [IndicatorController::class, 'deactivate'])->name('indicators.deactivate');

    Route::resource('relationships', IndicatorRelationshipController::class)->except(['show', 'destroy']);
    Route::patch('relationships/{relationship}/deactivate', [IndicatorRelationshipController::class, 'deactivate'])->name('relationships.deactivate');
});
