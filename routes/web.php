<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NewMsgController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\NewNumberController;
use App\Http\Controllers\SubscriberController;


// ******************************
// Auth
// ******************************

Auth::routes(['register' => false]);


// ******************************
// Front-End
// ******************************

Route::view('/', 'frontend.index');
Route::view('/product', 'frontend.product-details');
Route::view('/all-products', 'frontend.all-products');
Route::view('/about-us', 'frontend.about-us');
Route::view('/contact-us', 'frontend.contact-us');

Route::resource('/new-number', NewNumberController::class);
Route::resource('/new-msg', NewMsgController::class);


// ******************************
// Dashboard
// ******************************
Route::middleware(['auth'])->group(function () {
    
    // Home
    Route::get('/admin', [HomeController::class, 'index'])->name('home');

    // Users
    Route::resource('/admin/users', UserController::class);

    // subscriber
    Route::resource('/admin/subscribers', SubscriberController::class);

    // messages
    Route::resource('/admin/messages', ContactUsController::class);

});
