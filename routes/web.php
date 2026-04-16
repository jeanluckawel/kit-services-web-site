<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('pages.home');
//});


Route::get('/',[ \App\Http\Controllers\BlogController::class,'index'])->name('home');


Route::get('service', [ServiceController::class, 'index'])->name('service.index');
Route::get('about', [ServiceController::class, 'about'])->name('about');
Route::get('contact', [ServiceController::class, 'contact'])->name('contact');
Route::get('team', [ServiceController::class, 'team'])->name('team');
Route::get('galery', [\App\Http\Controllers\GaleryController::class, 'index'])->name('galery');
Route::get('blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog');
