<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('about_us');
Route::get('/our-team', [PageController::class, 'ourTeam'])->name('our_team');
?>