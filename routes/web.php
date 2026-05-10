<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register-user', [AuthController::class, 'register']);

Route::post('/login-user', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/validate-ticket/{id}', [EventController::class, 'validateTicket']);

Route::post('/comment/{id}', [EventController::class, 'comment']);

Route::get('/favorite/{id}', [EventController::class, 'favorite']);

Route::get('/profile', [EventController::class, 'profile']);

Route::post('/profile/update', [EventController::class, 'updateProfile']);

Route::get('/my-ticket', [EventController::class, 'myTicket']);

Route::get('/admin', [EventController::class, 'admin']);

Route::get('/admin/create', [EventController::class, 'create']);

Route::post('/admin/store', [EventController::class, 'store']);

Route::get('/admin/edit/{id}', [EventController::class, 'edit']);

Route::post('/admin/update/{id}', [EventController::class, 'update']);

Route::get('/admin/delete/{id}', [EventController::class, 'delete']);

Route::get('/event/{id}', [EventController::class, 'detail'])->middleware('auth');

Route::get('/checkout/{id}', [EventController::class, 'checkout']);

Route::get('/dashboard', [EventController::class, 'index']);

Route::get('/category/{kategori}', [EventController::class, 'category']);

Route::get('/payment/{id}', [EventController::class, 'payment']);

Route::get('/payment-success/{id}', [EventController::class, 'success']);

Route::get('/ticket/{id}', [EventController::class, 'ticket']);

Route::get('/search', [EventController::class, 'search']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [EventController::class, 'index'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
