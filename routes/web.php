<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//saat logout menampilkan login, jika login menampilkan dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Define your authenticated routes here
    Route::get('/home', function () {
        return view('pages.dashboard');
    })->name('home');

    Route::resource('users', UserController::class);
});
