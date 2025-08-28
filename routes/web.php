<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// controller
Route::get('/', [HomeController::class, 'show'])->name('index');
Route::get('/contact', [HomeController::class, 'show_contact'])->name('contact');
Route::get('/about', [HomeController::class, 'show_about'])->name('about');
Route::get('/product', [HomeController::class, 'show_product'])->name('product');



require __DIR__.'/auth.php';
