<?php

namespace App\Http\Controllers\Web;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [Home\HomeController::class, 'index'])->name('home');
Route::get('/about', [Home\HomeController::class, 'about'])->name('about');
Route::get('/contact', [Home\HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [Home\HomeController::class, 'sendContact'])->name('contact.send');

// Add a redirect from /login to /admin/login

Route::get('/login', function () {
    return redirect()->route('admin_login');
})->name('login');

// Admin routes
Route::prefix('admin')->name('admin_')->group(function () {
    require __DIR__.'/admin.php';
});
