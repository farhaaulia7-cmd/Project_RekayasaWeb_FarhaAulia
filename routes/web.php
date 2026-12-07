<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminProfileController;

Route::get('/', function () {
    return view('page.home');})->name('home');
Route::get('/about', function () {
    return view('page.about');})->name('about');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.process');

Route::middleware('admin')->group(function () {

Route::get('/admin', [DashboardController::class, 'index'])->name('admin.home');
Route::get('/admin/gallery', [AdminGalleryController::class, 'index'])->name('admin.gallery.index');    
Route::get('/admin/gallery/create', [AdminGalleryController::class, 'create'])->name('admin.gallery.create');
Route::post('/admin/gallery', [AdminGalleryController::class, 'store'])->name('admin.gallery.store');
Route::get('/admin/gallery/{id}/edit', [AdminGalleryController::class, 'edit'])->name('admin.gallery.edit');
Route::put('/admin/gallery/{id}', [AdminGalleryController::class, 'update'])->name('admin.gallery.update');
Route::delete('/admin/gallery/{id}', [AdminGalleryController::class, 'destroy'])->name('admin.gallery.destroy');

Route::get('/admin/profile', [AdminProfileController::class, 'index'])->name('admin.profile.index');
Route::get('/admin/profile/edit', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
Route::put('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');

Route::get('/admin/gallery/pdf', [AdminGalleryController::class, 'pdf'])->name('admin.gallery.pdf');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});