<?php

use App\Http\Controllers\ArtisanConsoleController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/cv', [PortfolioController::class, 'cv'])->name('cv');
Route::get('/api/profile', [PortfolioController::class, 'profileApi'])->name('api.profile');
Route::get('/api/projects', [PortfolioController::class, 'projectsApi'])->name('api.projects');

Route::get('/artisan', [ArtisanConsoleController::class, 'index'])->name('artisan.index');
Route::post('/artisan/login', [ArtisanConsoleController::class, 'login'])->name('artisan.login');
Route::post('/artisan/run', [ArtisanConsoleController::class, 'run'])->name('artisan.run');
Route::post('/artisan/logout', [ArtisanConsoleController::class, 'logout'])->name('artisan.logout');
