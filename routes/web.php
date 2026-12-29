<?php

use App\Http\Controllers\ArtisanConsoleController;
use App\Http\Controllers\PortfolioAdminController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/cv', [PortfolioController::class, 'cv'])->name('cv');
Route::get('/api/profile', [PortfolioController::class, 'profileApi'])->name('api.profile');
Route::get('/api/projects', [PortfolioController::class, 'projectsApi'])->name('api.projects');

Route::get('/admin', [PortfolioAdminController::class, 'index'])->name('admin.index');
Route::get('/admin/profile', [PortfolioAdminController::class, 'profile'])->name('admin.profile');
Route::get('/admin/content', [PortfolioAdminController::class, 'content'])->name('admin.content');
Route::get('/admin/contact', [PortfolioAdminController::class, 'contact'])->name('admin.contact');
Route::get('/admin/projects', [PortfolioAdminController::class, 'projects'])->name('admin.projects');
Route::post('/admin/login', [PortfolioAdminController::class, 'login'])->middleware('throttle:5,1')->name('admin.login');
Route::post('/admin/logout', [PortfolioAdminController::class, 'logout'])->name('admin.logout');
Route::put('/admin/profile', [PortfolioAdminController::class, 'updateProfile'])->name('admin.profile.update');
Route::put('/admin/content', [PortfolioAdminController::class, 'updateContent'])->name('admin.content.update');
Route::put('/admin/contact', [PortfolioAdminController::class, 'updateContact'])->name('admin.contact.update');
Route::post('/admin/projects', [PortfolioAdminController::class, 'saveProject'])->name('admin.projects.save');
Route::delete('/admin/projects/{project}', [PortfolioAdminController::class, 'deleteProject'])->name('admin.projects.delete');

Route::get('/artisan', [ArtisanConsoleController::class, 'index'])->name('artisan.index');
Route::post('/artisan/login', [ArtisanConsoleController::class, 'login'])->name('artisan.login');
Route::post('/artisan/run', [ArtisanConsoleController::class, 'run'])->name('artisan.run');
Route::post('/artisan/logout', [ArtisanConsoleController::class, 'logout'])->name('artisan.logout');
