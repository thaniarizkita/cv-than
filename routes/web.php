<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;
use App\Http\Controllers\ContactController;

// Welcome Page
Route::get('/', function () {
    return view('welcome-page');
});

// Home Page CV
Route::get('/home', [CvController::class, 'index'])->name('cv.index');
Route::get('/contact', [CvController::class, 'contact'])->name('cv.contact');


// Proses kirim pesan
Route::post('/send-message', [ContactController::class, 'send']);

Route::post('/kirim-pesan', [CvController::class, 'kirimPesan'])->name('cv.kirim.pesan');
