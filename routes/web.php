<?php

use App\Http\Controllers\ShowController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/all-shows',[ShowController::class, 'index'])->name("shows.index");
Route::get('/{slug}',[ShowController::class, 'show'])->name("show.details");